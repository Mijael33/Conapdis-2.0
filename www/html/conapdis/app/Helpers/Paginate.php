<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Eloquent\Builder; // Importa la clase Builder

class Paginate
{

    public static function get($model, $request, $tableName = null, $with = null, $where = null, $isBalance = false, $fechas = null, $searchRelations = null)
    {
        // Read DataTables input parameters
        $draw = $request->get('draw');
        // Normalizar parámetros de DataTables para evitar SQL inválido (OFFSET sin LIMIT)
        $start = $request->get('start');
        $rowperpage = $request->get('length');
        $start = is_numeric($start) ? (int)$start : 0;
        $rowperpage = is_numeric($rowperpage) ? (int)$rowperpage : 10; // valor por defecto seguro
        $columnIndex_arr = $request->get('order');
        $columnName_arr = $request->get('columns');
        $order_arr = $request->get('order');
        $search_arr = $request->get('search');

        $columnIndex = isset($columnIndex_arr[0]['column']) ? $columnIndex_arr[0]['column'] : 0;
        $columnName = isset($columnName_arr[$columnIndex]['data']) ? $columnName_arr[$columnIndex]['data'] : 'id';
        $columnSortOrder = isset($order_arr[0]['dir']) ? $order_arr[0]['dir'] : 'desc';
        $searchValue = isset($search_arr['value']) ? $search_arr['value'] : '';

        // Determine columns to search
        $searchableColumns = [];
        if ($tableName) {
            $searchableColumns = Schema::getColumnListing($tableName);
        } elseif (is_string($model)) {
            $modelInstance = new $model;
            $searchableColumns = $modelInstance->getConnection()->getSchemaBuilder()->getColumnListing($modelInstance->getTable());
        } else {
            $searchableColumns = $model->getConnection()->getSchemaBuilder()->getColumnListing($model->getTable());
        }


        // Handle model instantiation
        if (is_string($model)) {
            $model = new $model;
        }

        // Start building the query
        $query = $model->newQuery();

        // Apply additional where clauses
        if ($where) {
            $query->where($where);
        }

        // Apply date range filtering
        if (!empty($fechas['from']) && !empty($fechas['to'])) {
            $query->whereBetween('date_register', [$fechas['from'], $fechas['to']]);
        }

        // Apply eager loading of relationships
        if (isset($with)) {

            $query->with($with);
        }
        // Apply global search (base table columns + optional relation columns)
        $query->where(function ($q) use ($searchableColumns, $searchValue, $searchRelations) {
            if ($searchValue !== null && $searchValue !== '') {
                // Escape LIKE wildcards in user input
                $escaped = str_replace(['%', '_'], ['\\%', '\\_'], $searchValue);

                // Base table columns
                foreach ($searchableColumns as $column) {
                    if (Schema::hasColumn($q->getModel()->getTable(), $column)) {
                        $q->orWhere($column, 'like', '%' . $escaped . '%');
                    }
                }

                // Related columns (optional, controlled per-call to avoid impacting other modules)
                if (is_array($searchRelations)) {
                    foreach ($searchRelations as $relationName => $cols) {
                        if (is_array($cols) && !empty($cols)) {
                            $q->orWhereHas($relationName, function ($relationQuery) use ($cols, $escaped) {
                                $first = true;
                                foreach ($cols as $col) {
                                    if ($first) {
                                        $relationQuery->where($col, 'like', '%' . $escaped . '%');
                                        $first = false;
                                    } else {
                                        $relationQuery->orWhere($col, 'like', '%' . $escaped . '%');
                                    }
                                }
                            });
                        } elseif (is_string($cols) && $cols !== '') {
                            $q->orWhereHas($relationName, function ($relationQuery) use ($cols, $escaped) {
                                $relationQuery->where($cols, 'like', '%' . $escaped . '%');
                            });
                        } elseif (is_callable($cols)) {
                            // Allow custom per-relation search closure: function($relationQuery, $escaped) { ... }
                            $q->orWhereHas($relationName, function ($relationQuery) use ($cols, $escaped) {
                                $cols($relationQuery, $escaped);
                            });
                        }
                    }
                }
            }
        });

        // Get total records count (before filtering)
        $totalRecords = $query->count();

        // Apply sorting
        if ($columnName && in_array($columnName, $searchableColumns)) { // use $searchableColumns
            $query->orderBy($columnName, $columnSortOrder);
        } else {
            $query->orderBy('id', 'desc');
        }
        // Get total records count after filtering
        $totalRecordsWithFilter = $query->count();

        // Apply pagination
        if (is_numeric($rowperpage) && (int)$rowperpage > 0) {
            $records = $query->skip((int)$start)
                ->take((int)$rowperpage)
                ->get();
        } else {
            // Cuando DataTables envía length = -1 o inválido, no aplicar paginación para evitar OFFSET sin LIMIT
            $records = $query->get();
        }

        // Prepare the response
        $response = [
            'draw' => intval($draw),
            'iTotalRecords' => $totalRecords,
            'iTotalDisplayRecords' => $totalRecordsWithFilter, // Use the filtered count
            'aaData' => $records,
        ];

        if ($isBalance) {
            $response['income'] = 0; // You would calculate these values
            $response['expense'] = 0; // based on your data
        }

        return $response;
    }
}
