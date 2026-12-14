{{-- Partial para el encabezado/cintillo de los PDFs --}}
@php
    use App\Helpers\Utilities;
    $cintillo = Utilities::getPdfCintilloPath();
@endphp

@if($cintillo)
    <div style="margin: 0 !important; padding: 0 20px !important; width: 100%; text-align: center; position: relative; top: 0; line-height: 0; box-sizing: border-box;">
        <img style="object-fit: cover; width: 100%; height: auto; display: block; margin: 0 !important; padding: 0 !important; border: none; vertical-align: top; max-width: 100%;" src="{{ $cintillo }}" alt="Cintillo">
    </div>
@else
    {{-- Fallback a la imagen antigua si no hay cintillo configurado --}}
    <div style="margin: 0 !important; padding: 0 20px !important; width: 100%; text-align: center; position: relative; top: 0; line-height: 0; box-sizing: border-box;">
        <img style="object-fit: cover; width: 100%; height: auto; display: block; margin: 0 !important; padding: 0 !important; border: none; vertical-align: top; max-width: 100%;" src="{{ asset('images/cabecera.png') }}" alt="">
    </div>
@endif

