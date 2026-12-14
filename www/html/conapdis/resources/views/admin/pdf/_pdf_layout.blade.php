{{-- Layout base para PDFs con header y footer en todas las páginas --}}
{{-- Este layout incluye automáticamente el header y footer --}}
{{-- Uso: @extends('admin.pdf._pdf_layout') --}}
{{-- 
    IMPORTANTE: Este layout solo incluye header y footer una vez.
    Si necesitas repetir el header después de saltos de página,
    usa el enfoque directo (incluir header/footer en cada PDF).
--}}

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>@yield('title', 'Documento')</title>
    <style>
        @page {
            margin: 0 !important;
            padding: 0 !important;
        }
        
        html {
            margin: 0 !important;
            padding: 0 !important;
        }
        
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
            margin: 0 !important;
            padding: 0 !important;
        }
        
        .header-container {
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            page-break-inside: avoid;
            border: none !important;
        }
        
        .footer-container {
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            page-break-inside: avoid;
            border: none !important;
        }
        
        .html2pdf__page-break {
            page-break-before: always;
            margin-top: 0;
            padding-top: 0;
        }
        
        .page-break-with-header {
            page-break-before: always;
            margin-top: 0;
            padding-top: 0;
        }
        
        .page_break {
            page-break-before: always;
        }
        
        /* Estilos comunes */
        .center {
            text-align: center;
        }
        
        .font {
            font-size: 14px;
        }
        
        .justify {
            text-align: justify;
            text-justify: inter-word;
        }
        
        .titulo {
            font-weight: bold;
        }
        
        .nro-correlativo {
            color: red;
            font-size: 14px;
        }
        
        .derecha {
            text-align: left;
        }
        
        .izquierda {
            text-align: right;
        }
        
        .text-normal {
            font-size: 14px;
        }
        
        .text-medio {
            font-size: 14px;
        }
        
        .text-11 {
            font-size: 14px;
        }
        
        .text-small {
            font-size: 14px;
        }
        
        .text-9 {
            font-size: 14px;
        }
        
        .text-8 {
            font-size: 14px;
        }
        
        .espacio-superior {
            margin-top: -12px;
        }
        
        .espacio-superior-small {
            margin-top: 5px;
        }
        
        .ancho-medio {
            width: 50%;
        }
        
        .ancho-full {
            width: 100%;
        }
        
        .ancho-medio-alto {
            width: 75%;
        }
        
        .ancho-90 {
            width: 90%;
        }
        
        .table {
            border-collapse: collapse;
        }
        
        .borde {
            border: 1px solid #000;
        }
        
        .sin-borde {
            border: none;
        }
        
        /* Estilos adicionales específicos del PDF */
        @yield('styles')
    </style>
</head>
<body>
    {{-- Header en la primera página --}}
    <div class="header-container">
        @include('admin.pdf._pdf_header')
    </div>
    
    {{-- Contenido principal --}}
    @yield('content')
    
    {{-- Footer en la última página --}}
    <div class="footer-container">
        @include('admin.pdf._pdf_footer')
    </div>
</body>
</html>

