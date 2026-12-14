@extends('layout.default')

@section('content')
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h3 class="card-title mb-0">Configuraciones de PDF</h3>
    <a href="{{ route('admin.settings.index') }}" class="btn btn-sm btn-light">Volver a Configuraciones</a>
  </div>
  <div class="card-body">
    @if(session('success'))
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    @endif

    <form method="POST" action="{{ route('admin.settings.pdf-config.update') }}" enctype="multipart/form-data">
      @csrf

      <div class="row">
        <!-- Información de Contacto -->
        <div class="col-md-6">
          <h5 class="mb-3">Pie de Página</h5>
          
          {{-- Campos comentados temporalmente --}}
          {{--
          <div class="mb-3">
            <label class="form-label">Dirección</label>
            <textarea name="direccion" class="form-control" rows="4" placeholder="Ingrese la dirección completa (se mostrará formateada en el pie de página)">{{ old('direccion', $configs['direccion']) }}</textarea>
            <small class="text-muted">Esta dirección se mostrará formateada en el pie de página de los PDFs</small>
            @error('direccion')<div class="text-danger small">{{ $message }}</div>@enderror
          </div>

          <div class="mb-3">
            <label class="form-label">Teléfono</label>
            <input type="text" name="telefono" class="form-control" value="{{ old('telefono', $configs['telefono']) }}" placeholder="Ej: +58 212-1234567">
            @error('telefono')<div class="text-danger small">{{ $message }}</div>@enderror
          </div>

          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', $configs['email']) }}" placeholder="ejemplo@conapdis.gob.ve">
            @error('email')<div class="text-danger small">{{ $message }}</div>@enderror
          </div>
          --}}

          <div class="mb-3">
            <label class="form-label">Pie de Página</label>
            <textarea name="pie_pagina" id="pie_pagina_editor" class="form-control" rows="10" placeholder="Escriba el contenido del pie de página...">{{ old('pie_pagina', $configs['pie_pagina']) }}</textarea>
            <small class="text-muted">Use el editor para formatear el texto (negritas, cursivas, listas, etc.)</small>
            @error('pie_pagina')<div class="text-danger small">{{ $message }}</div>@enderror
          </div>
        </div>

        <!-- Imágenes -->
        <div class="col-md-6">
          <h5 class="mb-3">Imágenes</h5>

          <!-- Cintillo -->
          <div class="mb-4">
            <label class="form-label">Cintillo (Header)</label>
            @if($configs['cintillo'])
              <div class="mb-2">
                <img src="{{ asset('storage/uploads/settings/' . $configs['cintillo']) }}" 
                     alt="Cintillo actual" 
                     class="img-thumbnail" 
                     style="max-width: 100%; max-height: 150px;">
                <p class="text-muted small mb-0">Imagen actual</p>
              </div>
            @endif
            <input type="file" name="cintillo" class="form-control" accept="image/*">
            <small class="text-muted">Formato: JPG, PNG, GIF, SVG. Tamaño máximo: 2MB</small>
            @error('cintillo')<div class="text-danger small">{{ $message }}</div>@enderror
          </div>

          <!-- Logo -->
          <div class="mb-4">
            <label class="form-label">Logo</label>
            @if($configs['logo'])
              <div class="mb-2">
                <img src="{{ asset('storage/uploads/settings/' . $configs['logo']) }}" 
                     alt="Logo actual" 
                     class="img-thumbnail" 
                     style="max-width: 100%; max-height: 150px;">
                <p class="text-muted small mb-0">Imagen actual</p>
              </div>
            @endif
            <input type="file" name="logo" class="form-control" accept="image/*">
            <small class="text-muted">Formato: JPG, PNG, GIF, SVG. Tamaño máximo: 2MB</small>
            @error('logo')<div class="text-danger small">{{ $message }}</div>@enderror
          </div>

          <!-- Firma -->
          <div class="mb-4">
            <label class="form-label">Firma</label>
            @if($configs['firma'])
              <div class="mb-2">
                <img src="{{ asset('storage/uploads/settings/' . $configs['firma']) }}" 
                     alt="Firma actual" 
                     class="img-thumbnail" 
                     style="max-width: 100%; max-height: 150px;">
                <p class="text-muted small mb-0">Imagen actual</p>
              </div>
            @endif
            <input type="file" name="firma" class="form-control" accept="image/*">
            <small class="text-muted">Formato: JPG, PNG, GIF, SVG. Tamaño máximo: 2MB</small>
            @error('firma')<div class="text-danger small">{{ $message }}</div>@enderror
          </div>
        </div>
      </div>

      <div class="mt-4 pt-3 border-top">
        <button type="submit" class="btn btn-primary">Guardar Configuraciones</button>
        <a href="{{ route('admin.settings.index') }}" class="btn btn-light">Cancelar</a>
      </div>
    </form>
  </div>
</div>

@push('scripts')
<!-- TinyMCE CDN (versión sin API key requerida) -->
<script src="https://cdn.jsdelivr.net/npm/tinymce@6/tinymce.min.js"></script>
<script>
  document.addEventListener('DOMContentLoaded', function() {
    tinymce.init({
      selector: '#pie_pagina_editor',
      height: 400,
      menubar: false,
      plugins: [
        'advlist', 'autolink', 'lists', 'link', 'charmap',
        'anchor', 'searchreplace', 'visualblocks', 'code',
        'insertdatetime', 'table', 'help', 'wordcount'
      ],
      toolbar: 'undo redo | fontfamily fontsize | formatselect | ' +
        'bold italic underline | forecolor backcolor | alignleft aligncenter ' +
        'alignright alignjustify | bullist numlist outdent indent | ' +
        'removeformat | code | help',
      font_size_formats: '8pt 9pt 10pt 11pt 12pt 14pt 16pt 18pt 20pt 24pt 36pt',
      font_family_formats: 'Arial=arial,helvetica,sans-serif;Courier New=courier new,courier;Times New Roman=times new roman,times;Verdana=verdana,geneva',
      content_style: 'body { font-family: Arial, sans-serif; font-size: 10px; line-height: 1.1; text-align: center; } p { margin: 0 !important; padding: 0 !important; line-height: 1.1 !important; }',
      // Configurar formato por defecto para reducir espacios entre líneas
      forced_root_block: 'p',
      forced_root_block_attrs: {
        style: 'margin: 0; padding: 0; line-height: 1.1; text-align: center; font-size: 10px;'
      },
      // Reducir espaciado entre párrafos
      paragraph_separator: 'p',
      // Configurar que los saltos de línea sean simples
      br_in_pre: false,
      // Configurar que los párrafos nuevos tengan el formato correcto
      init_instance_callback: function(editor) {
        editor.on('NewBlock', function(e) {
          editor.dom.setAttrib(e.element, 'style', 'margin: 0; padding: 0; line-height: 1.1; text-align: center; font-size: 10px;');
        });
      },
      language: 'es',
      branding: false,
      promotion: false,
      // Establecer tamaño de fuente por defecto a 10px
      default_text_color: '#000000',
      setup: function(editor) {
        // Asegurar que el contenido se guarde al enviar el formulario
        editor.on('change', function() {
          editor.save();
        });
        
        // Establecer tamaño de fuente por defecto cuando se inicializa
        editor.on('init', function() {
          editor.execCommand('FontSize', false, '10pt');
          editor.execCommand('FontName', false, 'Arial');
        });
      }
    });
  });
</script>
@endpush
@endsection

