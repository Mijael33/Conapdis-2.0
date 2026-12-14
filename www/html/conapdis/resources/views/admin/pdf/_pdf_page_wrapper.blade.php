{{-- Wrapper para incluir header y footer en cada página --}}
{{-- Uso: @include('admin.pdf._pdf_page_wrapper', ['content' => 'contenido aquí']) --}}

{{-- Header --}}
<div class="header-container" style="margin: 0 !important; padding: 0 !important; width: 100% !important; page-break-inside: avoid;">
    @include('admin.pdf._pdf_header')
</div>

{{-- Contenido --}}
{{ $content ?? '' }}

{{-- Footer --}}
<div class="footer-container" style="margin: 0 !important; padding: 0 !important; width: 100% !important; page-break-inside: avoid;">
    @include('admin.pdf._pdf_footer')
</div>

