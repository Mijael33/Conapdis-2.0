{{-- Estilos CSS para el pie de página en PDFs --}}
{{-- Incluir este partial en el <head> de los PDFs: @include('admin.pdf._pdf_footer_styles') --}}
<style>
    #pie-pagina {
        font-size: 10px !important;
        text-align: center !important;
        font-family: Arial, sans-serif !important;
    }
    
    #pie-pagina * {
        font-size: 10px !important;
    }
    
    .mt-2.parrafo p,
    .mt-2.parrafo p * {
        font-size: 10px !important;
        text-align: center !important;
    }
</style>

