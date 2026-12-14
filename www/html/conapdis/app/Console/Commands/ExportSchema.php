<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ExportSchema extends Command
{
    protected $signature = 'schema:export {connection? : The DB connection name (default connection if omitted)}';
    protected $description = 'Export database schema (tables, columns, indexes) to storage/app/schema-{connection}.json';

    public function handle(): int
    {
        $connection = $this->argument('connection') ?: config('database.default');
        $this->info("Exporting schema for connection: {$connection}");

        $conn = DB::connection($connection);
        $database = $conn->getDatabaseName();

        // Tables
        $tables = collect($conn->select(<<<SQL
            SELECT TABLE_NAME
            FROM INFORMATION_SCHEMA.TABLES
            WHERE TABLE_SCHEMA = ?
            ORDER BY TABLE_NAME
        SQL, [$database]))->pluck('TABLE_NAME')->values();

        $result = [];

        foreach ($tables as $table) {
            // Columns
            $columns = collect($conn->select(<<<SQL
                SELECT COLUMN_NAME, COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA
                FROM INFORMATION_SCHEMA.COLUMNS
                WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ?
                ORDER BY ORDINAL_POSITION
            SQL, [$database, $table]))
                ->map(function ($col) {
                    return [
                        'name' => $col->COLUMN_NAME,
                        'type' => $col->COLUMN_TYPE,
                        'nullable' => $col->IS_NULLABLE === 'YES',
                        'default' => $col->COLUMN_DEFAULT,
                        'extra' => $col->EXTRA,
                    ];
                })->values()->all();

            // Indexes
            $indexes = collect($conn->select(<<<SQL
                SELECT INDEX_NAME, NON_UNIQUE, GROUP_CONCAT(COLUMN_NAME ORDER BY SEQ_IN_INDEX) AS columns
                FROM INFORMATION_SCHEMA.STATISTICS
                WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ?
                GROUP BY INDEX_NAME, NON_UNIQUE
            SQL, [$database, $table]))
                ->map(function ($idx) {
                    return [
                        'name' => $idx->INDEX_NAME,
                        'unique' => $idx->NON_UNIQUE == 0,
                        'columns' => explode(',', (string) $idx->columns),
                    ];
                })->values()->all();

            $result[$table] = [
                'columns' => $columns,
                'indexes' => $indexes,
            ];
        }

        $path = storage_path("app/schema-{$connection}.json");
        if (!is_dir(dirname($path))) {
            mkdir(dirname($path), 0777, true);
        }
        file_put_contents($path, json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        $this->info("Schema written to: {$path}");

        return self::SUCCESS;
    }
}
