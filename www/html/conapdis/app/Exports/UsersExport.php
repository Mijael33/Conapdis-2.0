<?php

namespace App\Exports;

use App\User;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class UsersExport implements FromCollection,WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function headings(): array
    {
        return [
            'Id',
            'Cédula',
            'Nombre',
            'Apellidos'

        ];
    }
    public function collection()
    {
         $users = DB::table('sexos')->select('id','nombre')->get();
         return $users;

    }
}