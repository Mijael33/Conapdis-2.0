{{-- Ejemplo de cómo usar guide_inspection.blade.php con el layout base --}}
{{-- NOTA: Este es solo un ejemplo. El enfoque actual (sin layout) es mejor para PDFs con saltos de página --}}

@extends('admin.pdf._pdf_layout')

@section('title', 'Guía de Inspección')

@section('styles')
    {{-- Estilos específicos de este PDF --}}
    table {
        font-family: arial, sans-serif;
        border-collapse: collapse;
        width: 100%;
    }

    .page_break {
        page-break-before: always;
    }

    table th,
    table tr,
    table td {
        border: solid 1px;
    }
@endsection

@section('content')
    <!-- <h4 style="text-align:center">CONSEJO NACIONAL PARA LAS PERSONAS CON DISCAPACIDAD</h4> -->
    <h5 style="text-align:center">1.	GUIA DE INSPECCIÓN</h5>

    <div class="inspeccion">
        <table>
            <tr>
                <td  style="font-size: 12px;text-align:center">Guía N°:  {{ $guide->num_guia}} <strong></strong></td>
                <td  style="font-size: 12px;text-align:center">Fecha : {{ $guide->date_inspection}}<strong></strong></td>
            </tr>
        </table>
    </div><br><br>
    
    {{-- Aquí iría todo el contenido del PDF --}}
    {{-- ... resto del contenido ... --}}
    
    {{-- IMPORTANTE: Si necesitas repetir el header después de un salto de página, 
         debes incluirlo manualmente así: --}}
    <div class="page_break" style="page-break-before: always; margin-top: 0; padding-top: 0;"></div>
    {{-- Encabezado/Cintillo repetido en nueva página --}}
    <div class="header-container">
        @include('admin.pdf._pdf_header')
    </div>
    
    {{-- Continuar con el contenido de la nueva página --}}
    {{-- ... más contenido ... --}}
@endsection

