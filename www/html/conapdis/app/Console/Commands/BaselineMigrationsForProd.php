<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class BaselineMigrationsForProd extends Command
{
    protected $signature = 'migrations:baseline-prod \
        {--connection=mysql_prodclone : Target connection to baseline} \
        {--diff=storage/app/schema-diff.json : Path to schema diff JSON}';

    protected $description = 'Seed the migrations table in the target DB so that only needed migrations (based on schema diff) will run.';

    public function handle(): int
    {
        $connection = $this->option('connection');
        $diffPath = base_path(str_replace(['\\','/'], DIRECTORY_SEPARATOR, $this->option('diff')));

        if (!file_exists($diffPath)) {
            $this->error("Diff file not found at {$diffPath}. Run schema:export and schema:diff first.");
            return self::FAILURE;
        }

        $diff = json_decode(file_get_contents($diffPath), true) ?: [];
        $missingTables = collect($diff['missing_tables'] ?? [])->flip();
        $tableDiffs = collect($diff['table_diffs'] ?? []);

        $this->info('Analyzing migration files...');
        $migrationDir = database_path('migrations');
        $files = collect(File::files($migrationDir))
            ->sortBy(fn($f) => $f->getFilename())
            ->values();

        $toRun = [];
        $toSeed = [];

        foreach ($files as $file) {
            $name = $file->getFilename();
            $code = File::get($file->getPathname());

            // Attempt to detect create table
            if (preg_match("/Schema::create\(['\"]([a-zA-Z0-9_]+)['\"]\)/", $code, $m)) {
                $table = $m[1];
                if ($missingTables->has($table)) {
                    $toRun[] = $name;
                } else {
                    $toSeed[] = $name;
                }
                continue;
            }

            // Detect add columns on existing table
            if (preg_match_all("/Schema::table\(['\"]([a-zA-Z0-9_]+)['\"],\s*function\s*\(.*?\$table\).*?\{(.*?)\}\);/s", $code, $blocks, PREG_SET_ORDER)) {
                $shouldRun = false;
                foreach ($blocks as $b) {
                    $table = $b[1];
                    $body = $b[2];
                    // Roughly extract added columns: $table->type('column')
                    if (!$tableDiffs->has($table)) {
                        continue;
                    }
                    $missingCols = collect($tableDiffs[$table]['missing_columns'] ?? []);
                    if ($missingCols->isEmpty()) continue;

                    if (preg_match_all("/\$table->\w+\(['\"]([a-zA-Z0-9_]+)['\"][^)]*\)/", $body, $colMatches)) {
                        $added = collect($colMatches[1]);
                        if ($added->intersect($missingCols)->isNotEmpty()) {
                            $shouldRun = true;
                        }
                    }
                }
                if ($shouldRun) {
                    $toRun[] = $name;
                } else {
                    $toSeed[] = $name;
                }
                continue;
            }

            // Otherwise default to seed (skip)
            $toSeed[] = $name;
        }

        $this->table(['Action','Count'], [
            ['Run', count($toRun)],
            ['Seed (skip)', count($toSeed)],
        ]);

        $conn = DB::connection($connection);
        // Ensure migrations table exists
        try {
            $conn->table('migrations')->first();
        } catch (\Throwable $e) {
            $this->warn('Migrations table not found; creating...');
            // Create schema by running migrate:install on that connection
            \Artisan::call('migrate:install', ['--database' => $connection]);
        }

        // Insert seed entries avoiding duplicates
        $existing = $conn->table('migrations')->pluck('migration')->flip();
        $batch = (int) ($conn->table('migrations')->max('batch') ?? 0) + 1;
        $rows = [];
        foreach ($toSeed as $migration) {
            $nameOnly = preg_replace('/\\.php$/', '', $migration);
            if ($existing->has($nameOnly)) continue;
            $rows[] = [
                'migration' => $nameOnly,
                'batch' => $batch,
            ];
        }
        if (!empty($rows)) {
            $conn->table('migrations')->insert($rows);
        }

        $this->info('Baseline complete. Summary:');
        $this->line(' - Seeded '.count($rows).' migrations as already run.');
        $this->line(' - Remaining to run on prod: '.count($toRun).' (create tables and needed adds).');

        // Save plan for review
        $plan = [
            'to_run' => $toRun,
            'seeded' => array_map(fn($f) => preg_replace('/\\.php$/', '', $f), $toSeed),
        ];
        $planPath = storage_path('app/migration-plan-prod.json');
        file_put_contents($planPath, json_encode($plan, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        $this->info("Plan written to: {$planPath}");

        return self::SUCCESS;
    }
}
