<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class DiffSchema extends Command
{
    protected $signature = 'schema:diff {from} {to}';
    protected $description = 'Diff two exported schemas (by connection name) and write a report to storage/app/schema-diff.json';

    public function handle(): int
    {
        $from = $this->argument('from');
        $to = $this->argument('to');

        $fromPath = storage_path("app/schema-{$from}.json");
        $toPath = storage_path("app/schema-{$to}.json");

        if (!file_exists($fromPath) || !file_exists($toPath)) {
            $this->error('Schema exports not found. Run schema:export for both connections first.');
            return self::FAILURE;
        }

        $fromSchema = json_decode(file_get_contents($fromPath), true) ?: [];
        $toSchema = json_decode(file_get_contents($toPath), true) ?: [];

        $report = [
            'missing_tables' => [],
            'extra_tables' => [],
            'table_diffs' => [],
        ];

        // Tables missing in $to
        foreach ($fromSchema as $table => $meta) {
            if (!array_key_exists($table, $toSchema)) {
                $report['missing_tables'][] = $table;
            }
        }
        // Tables in $to but not in $from
        foreach ($toSchema as $table => $_) {
            if (!array_key_exists($table, $fromSchema)) {
                $report['extra_tables'][] = $table;
            }
        }

        // Column-level diffs for shared tables
        $normalizeCols = function (array $cols) {
            $out = [];
            foreach ($cols as $c) {
                $out[$c['name']] = [
                    'type' => strtolower($c['type']),
                    'nullable' => (bool) $c['nullable'],
                    'default' => $c['default'],
                    'extra' => strtolower((string) $c['extra']),
                ];
            }
            return $out;
        };

        foreach ($fromSchema as $table => $meta) {
            if (!array_key_exists($table, $toSchema)) {
                continue;
            }

            $fromCols = $normalizeCols($meta['columns'] ?? []);
            $toCols = $normalizeCols($toSchema[$table]['columns'] ?? []);

            $missingColumns = array_values(array_diff(array_keys($fromCols), array_keys($toCols)));
            $extraColumns = array_values(array_diff(array_keys($toCols), array_keys($fromCols)));

            $changed = [];
            foreach ($fromCols as $col => $def) {
                if (!isset($toCols[$col])) continue;
                $toDef = $toCols[$col];
                $delta = [];
                foreach (['type','nullable','default','extra'] as $k) {
                    if ($def[$k] !== $toDef[$k]) {
                        $delta[$k] = ['from' => $def[$k], 'to' => $toDef[$k]];
                    }
                }
                if ($delta) {
                    $changed[$col] = $delta;
                }
            }

            if ($missingColumns || $extraColumns || $changed) {
                $report['table_diffs'][$table] = [
                    'missing_columns' => $missingColumns,
                    'extra_columns' => $extraColumns,
                    'changed_columns' => $changed,
                ];
            }
        }

        $outPath = storage_path('app/schema-diff.json');
        file_put_contents($outPath, json_encode($report, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        $this->info("Diff written to: {$outPath}");

        return self::SUCCESS;
    }
}
