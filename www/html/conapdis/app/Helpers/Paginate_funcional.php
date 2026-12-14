<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Schema;

class Paginate
{
    public static function get($model, $request, $tableName = null, $with = null, $where = null, $isBalance = false, $fechas = null)

    {
        ## Read value
        $draw = $request->get('draw');
        $start = $request->get("start");
        $rowperpage = $request->get("length"); // Rows display per page

        $columnIndex_arr = $request->get('order');
        $columnName_arr = $request->get('columns');
        $order_arr = $request->get('order');
        $search_arr = $request->get('search');

        $columnIndex = isset($columnIndex_arr[0]['column']) ? $columnIndex_arr[0]['column'] : 0; // Column index
        $columnName = isset($columnName_arr[$columnIndex]['data']) ? $columnName_arr[$columnIndex]['data'] : 'id'; // Column name
        $columnSortOrder = isset($order_arr[0]['dir']) ? $order_arr[0]['dir'] : 'desc'; // asc or desc
        $searchValue = isset($search_arr['value']) ? $search_arr['value'] : ''; // Search value

        $colunmsName = Schema::getColumnListing($tableName);

        // Validamos el tipo de modelo
        if (is_string($model)) {
            // Si es un string, creamos una nueva instancia del modelo
            $model = new $model;
        }

        // Construimos la consulta base
        $query = $model->newQuery();

        if ($where) {
            $query->where($where);
        }

        if (!empty($fechas['from']) && !empty($fechas['to'])) {
            $query->whereBetween('date_register', [$fechas['from'], $fechas['to']]);
        }

        // Obtenemos el total de registros con filtro
        $totalRecordsWithFilter = $query->count();

        // Aplicamos el ordenamiento
        if ($columnName && in_array($columnName, $colunmsName)) {
            $query->orderBy($columnName, $columnSortOrder);
        } else {
            $query->orderBy('id', 'desc');
        }

        // Aplicamos las relaciones
        if (isset($with)) {
            $query->with($with);
        }

        // Aplicamos la búsqueda si hay un valor de búsqueda
        if (!empty($searchValue)) {
            $query->where(function ($q) use ($colunmsName, $searchValue) {
                foreach ($colunmsName as $column) {
                    $q->orWhere($column, 'like', '%' . $searchValue . '%');
                }
            });
        }

        // Aplicamos la paginación
        $records = $query->skip($start)
            ->take($rowperpage)
            ->get();

        // Obtenemos el total de registros sin filtro
        $totalRecords = $query->count();

        if ($isBalance) {
            $response = [
                'draw' => intval($draw),
                'iTotalRecords' => $totalRecords,
                'iTotalDisplayRecords' => $totalRecordsWithFilter,
                'aaData' => $records,
                'income' => 0,
                'expense' => 0,
            ];
        } else {
            $response = [
                'draw' => intval($draw),
                'iTotalRecords' => $totalRecords,
                'iTotalDisplayRecords' => $totalRecordsWithFilter,
                'aaData' => $records
            ];
        }

        return $response;
    }
}
