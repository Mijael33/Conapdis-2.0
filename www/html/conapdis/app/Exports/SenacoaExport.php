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

class SenacoaExport implements FromCollection, WithHeadings, WithColumnWidths, WithStyles
{
    use Exportable;

    private $estado;
    private $tipo_discapacidad;
    private $grado_discapacidad;
    private $geographic_location;
    private $type_interprete_id;
    private $from;
    private $to;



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

    public function geographic_location($geographic_location)
    {
        $this->geographic_location = $geographic_location;

        return $this;
    }

    public function type_interprete_id($type_interprete_id)
    {
        $this->type_interprete_id = $type_interprete_id;

        return $this;
    }
    public function from($from)
    {
        $this->from = $from;

        return $this;
    }

    public function to($to)
    {
        $this->to = $to;

        return $this;
    }

    public function headings(): array
    {
        return [
            'CÉDULA',
            'F. NAC',
            'DISCAPACIDAD',
            'NOMBRE',
            'APELLIDO',
            'SEXO',
            'N° CERTIF.',
            'UBICACIÓN',
            'FECHA REGISTRO'

        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 10,
            'B' => 10,
            'C' => 10,
            'D' => 10,
            'E' => 10,
            'F' => 10,
            'G' => 10,
            'H' => 10,
            'I' => 10,
            'J' => 10,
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
        $query = DB::table('gs_interpreters as g')->join('estados as es', 'g.estado_id', '=', 'es.id')
            ->join('tipos_discapacidades as td', 'g.tipo_discapacidad_id', '=', 'td.id')
            ->select('g.identity_card', 'g.date_of_birth', 'td.nombre', 'g.first_name', 'g.last_name', 'g.sex', 'g.number_certificate', 'g.geographic_location', 'g.date_register');

        // Aplicar filtros de fecha si están definidos
        if ($this->from && $this->to) {
            $query->whereBetween('g.date_register', [$this->from, $this->to]);
        }
        if ($this->estado) {
            $query = $query->where('g.estado_id', $this->estado);
        }

        if ($this->tipo_discapacidad) {
            $query = $query->where('g.tipo_discapacidad_id', $this->tipo_discapacidad);
        }

        if ($this->grado_discapacidad) {
            $query = $query->where('g.grado_discapacidad_id', $this->grado_discapacidad);
        }

        if ($this->type_interprete_id) {
            $query = $query->where('g.type_interprete_id', $this->type_interprete_id);
        }

        if ($this->geographic_location) {
            $query = $query->where('g.geographic_location', $this->geographic_location);
        }

        return $query->get();
    }
}
