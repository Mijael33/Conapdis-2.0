<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ReportFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => 'Reporte de pedidos por cliente',
            'description' => 'Pedidos agrupados por cliente con total por fecha.',
            'main_table' => 'orders',
            'selected_columns' => [
                ['table_alias' => 'o', 'column_name' => 'id', 'display_name' => 'ID Pedido'],
                ['table_alias' => 'c', 'column_name' => 'name', 'display_name' => 'Nombre Cliente']
            ],
            'joins' => [
                ['type' => 'INNER JOIN', 'target_table' => 'customers', 'target_alias' => 'c', 'on_clause' => 'o.customer_id = c.id']
            ],
            'default_filters' => [
                ['column' => 'o.created_at', 'operator' => '>=', 'value' => now()->subMonths(3)->toDateString(), 'type' => 'date', 'is_user_configurable' => true, 'label' => 'Desde']
            ],
            'default_sort_by' => [
                ['column' => 'o.created_at', 'direction' => 'DESC']
            ],
            'module_id' => 1,
            'is_active' => true,
            'created_by' => 1,
            'updated_by' => 1,
        ];
    }
}