<?php

namespace App\Exports;


use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Style;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithDrawings;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use App\Models\TrainingAttendances;

class TrainingAttendancesExport implements FromCollection, WithHeadings, WithColumnWidths, WithStyles
{
    use Exportable;

    private $estado;
    private $tipo_discapacidad;
    private $grado_discapacidad;
    private $sexo;
    private $workshop;


    public function estado($estado)
    {
        $this->estado = $estado;

        return $this;
    }

    public function tipo_discapacidad($tipo_discapacidad)
    {
        $this->tipo_discapacidad = $tipo_discapacidad;

        return $this;
    }

    public function grado_discapacidad($grado_discapacidad)
    {
        $this->grado_discapacidad = $grado_discapacidad;

        return $this;
    }

    public function sexo($sexo)
    {
        $this->sexo = $sexo;

        return $this;
    }

    public function workshop($workshop)
    {
        $this->workshop = $workshop;

        return $this;
    }

    public function headings(): array
    {
        return [
            'FECHA',
            'NOMBRE',
            'APELLIDO',
            'DISCAPACIDAD',
            'CÉDULA',
            'EDAD',
            'SEXO',
            'TALLER',

        ];
    }
    public function columnWidths(): array
    {
        return [
            'A' => 5,
            'A' => 10,
            'B' => 10,
            'C' => 20,
            'D' => 15,
            'E' => 10,
            'F' => 15,
            'G' => 15
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => [
                    'bold' => true,
                    'color' => ['argb' => '000000'] // Rojo
                ],
                'alignment' => [
                    'horizontal' => 'center',
                    'vertical' => 'center'
                ],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                        'color' => ['argb' => 'FF000000'] // Negro
                    ]
                ],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['argb' => 'FFDCDCDC'] // Gris claro
                ],
            ],
            // Estilo para las demás filas
            2 => [
                'borders' => [
                    'outline' => [
                        'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                        'color' => ['argb' => 'FF000000']
                    ]
                ],
                'alignment' => [
                    'horizontal' => 'center',
                    'vertical' => 'center'
                ],

            ]

        ];
    }

    /* public function drawings()
    {
        $drawing = new Drawing();
        $drawing->setName('Logo');
        $drawing->setDescription('Logo de la empresa');
        $drawing->setPath('ruta/a/tu/logo.png');   
        $drawing->setHeight(100);
        $drawing->setCoordinates('A1');

        return $drawing;
    } */

    public function collection()
    {
        $query = DB::table('gform_attendances as g')->join('estados as es', 'g.estado_id', '=', 'es.id')
            ->join('gform_workshops as w', 'g.workshop_id', '=', 'w.id')
            ->join('tipos_discapacidades as td', 'g.tipo_discapacidad_id', '=', 'td.id')
            ->join('sexos as s', 'g.sex_id', '=', 's.id')
            ->select(
                DB::raw("DATE_FORMAT(w.created_at, '%d/%m/%Y') as fecha"),
                'g.first_name',
                'g.last_name',
                'td.nombre as discapacidad',
                'g.identity_card',
                'g.age',
                's.nombre',
                'w.description'
            );

        if ($this->estado) {
            $query = $query->where('g.estado_id', $this->estado);
        }

        if ($this->tipo_discapacidad) {
            $query = $query->where('g.tipo_discapacidad_id', $this->tipo_discapacidad);
        }

        if ($this->grado_discapacidad) {
            $query = $query->where('g.grado_discapacidad_id', $this->grado_discapacidad);
        }

        if ($this->sexo) {
            $query = $query->where('g.sexo_id', $this->sexo);
        }

        if ($this->workshop) {
            $query = $query->where('g.workshop_id', $this->workshop);
        }

        return $query->get();
    }
}
