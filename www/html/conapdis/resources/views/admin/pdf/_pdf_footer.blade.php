{{-- Partial para el pie de página de los PDFs --}}
{{-- Estructura compatible con los PDFs existentes --}}
@php
    use App\Helpers\Utilities;
    $piePagina = Utilities::getPdfPiePagina();
    $direccion = Utilities::getPdfDireccion();
    $telefono = Utilities::getPdfTelefono();
    $email = Utilities::getPdfEmail();
    
    // Procesar el HTML del pie de página para eliminar márgenes de párrafos
    if ($piePagina) {
        // Extraer text-align si existe en algún párrafo
        $textAlign = 'center';
        if (preg_match('/text-align:\s*([^;"]+)/i', $piePagina, $alignMatch)) {
            $textAlign = trim($alignMatch[1]);
        }
        
        // Reemplazar TODOS los <p> con estilos forzados (más eficiente)
        $piePagina = preg_replace(
            '/<p[^>]*>/i',
            '<p style="margin: 0 !important; padding: 0 !important; line-height: 1.1 !important; text-align: ' . $textAlign . ' !important;">',
            $piePagina
        );
    }
@endphp

@if($piePagina)
    <div class="mt-2 parrafo" style="margin-top: 5px !important; margin-bottom: 0 !important; padding: 0 !important; page-break-inside: avoid;">
        <p id="pie-pagina" style="margin: 0 !important; padding: 0 !important; line-height: 1.2 !important;">
            {{-- Pie de página principal (HTML del editor) --}}
            @if($piePagina)
                {!! $piePagina !!}
            @endif
            
            
        </p>
    </div>
@endif
