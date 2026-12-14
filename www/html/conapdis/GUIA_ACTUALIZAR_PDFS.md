# Guía para Actualizar PDFs con Partials Reutilizables

Esta guía explica cómo actualizar tus PDFs para usar los partials de encabezado y pie de página desde settings.

## Partials Creados

1. **`resources/views/admin/pdf/_pdf_header.blade.php`** - Encabezado/Cintillo
2. **`resources/views/admin/pdf/_pdf_footer.blade.php`** - Pie de página

## Cómo Actualizar un PDF

### Paso 1: Reemplazar el Encabezado

**ANTES:**
```blade
<div class="logo">
    <img style="object-fit: cover;" src="{{ asset('images/cabecera.png') }}" width="700" alt="">
    <h4 style="text-align:center">TÍTULO DEL DOCUMENTO</h4>
</div>
```

**DESPUÉS:**
```blade
{{-- Encabezado/Cintillo desde settings --}}
@include('admin.pdf._pdf_header')

<h4 style="text-align:center">TÍTULO DEL DOCUMENTO</h4>
```

### Paso 2: Reemplazar el Footer

**ANTES:**
```blade
<div class="mt-2 parrafo">
    <p style="text-align: center;font-size: 14px;">
        <strong>Sede de la Gerencia de Fiscalización:</strong> Av Urdaneta...
        <strong>Sede de Presidencia Conapdis:</strong> Av Casanova...
    </p>
</div>
```

**DESPUÉS:**
```blade
{{-- Pie de página desde settings --}}
@include('admin.pdf._pdf_footer')
```

### Paso 3: Si el PDF no tiene footer, agregarlo antes de `</body>`

```blade
    {{-- Contenido del PDF --}}
    
    {{-- Pie de página desde settings --}}
    @include('admin.pdf._pdf_footer')
</body>
</html>
```

## PDFs que Necesitan Actualización

Basado en la estructura encontrada, estos son los PDFs en `resources/views/admin/pdf/`:

### ✅ Ya Actualizados (Ejemplos)
- `boleta_sancionatoria_1.blade.php`
- `acta.blade.php`

### 📝 Pendientes de Actualizar
- `boleta_sancionatoria_2.blade.php`
- `boletaOrdenamiento.blade.php`
- `certificado_abi.blade.php`
- `guide_inspection.blade.php`
- `inspection_request.blade.php`
- `ordering_ballot.blade.php`
- `boleta_sancionatoria_1_copia.blade.php` (si se usa)
- `boleta_sancionatoria_2.blade copy.php` (si se usa)

## Ejemplo Completo

### Antes:
```blade
<html>
<head>
    <style>
        /* estilos */
    </style>
</head>
<body>
    <div class="logo">
        <img style="object-fit: cover;" src="{{ asset('images/cabecera.png') }}" width="700" alt="">
        <h4 style="text-align:center">TÍTULO</h4>
    </div>
    
    {{-- Contenido del PDF --}}
    <p>Contenido aquí...</p>
    
    <div class="footer">
        <p>Información de contacto hardcodeada...</p>
    </div>
</body>
</html>
```

### Después:
```blade
<html>
<head>
    <style>
        /* estilos */
    </style>
</head>
<body>
    {{-- Encabezado/Cintillo desde settings --}}
    @include('admin.pdf._pdf_header')
    
    <h4 style="text-align:center">TÍTULO</h4>
    
    {{-- Contenido del PDF --}}
    <p>Contenido aquí...</p>
    
    {{-- Pie de página desde settings --}}
    @include('admin.pdf._pdf_footer')
</body>
</html>
```

## Ventajas de Usar Partials

1. **Centralización**: Cambias el encabezado/pie en un solo lugar
2. **Consistencia**: Todos los PDFs usan la misma configuración
3. **Mantenibilidad**: Fácil de actualizar y mantener
4. **Configuración desde Admin**: Se actualiza desde el panel de settings sin tocar código

## Notas Importantes

- Los partials usan `Utilities::getPdfCintilloPath()` que retorna la ruta absoluta del archivo (necesario para PDFs)
- Si no hay cintillo configurado, se usa el fallback a `images/cabecera.png`
- El footer solo se muestra si hay al menos una configuración (pie_pagina, direccion, telefono, email)
- Los estilos del footer son básicos y se pueden personalizar editando el partial

## Personalización del Footer

Si necesitas personalizar el estilo del footer, edita:
`resources/views/admin/pdf/_pdf_footer.blade.php`

Puedes modificar:
- Tamaño de fuente
- Colores
- Espaciado
- Layout (columnas, etc.)




