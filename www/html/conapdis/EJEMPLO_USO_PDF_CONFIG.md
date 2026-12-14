# Ejemplo de Uso de Configuraciones PDF en Utilities

Este documento muestra cómo usar los métodos del helper `Utilities` para obtener las configuraciones de PDF en tus archivos.

## Métodos Disponibles

### Texto
- `Utilities::getPdfDireccion()` - Obtiene la dirección
- `Utilities::getPdfTelefono()` - Obtiene el teléfono
- `Utilities::getPdfEmail()` - Obtiene el email
- `Utilities::getPdfPiePagina()` - Obtiene el texto del pie de página

### Imágenes (Rutas Absolutas - Para PDFs)
- `Utilities::getPdfCintilloPath()` - Ruta absoluta del cintillo (para usar en PDF)
- `Utilities::getPdfLogoPath()` - Ruta absoluta del logo
- `Utilities::getPdfFirmaPath()` - Ruta absoluta de la firma

### Imágenes (URLs - Para Vistas Web)
- `Utilities::getPdfCintilloUrl()` - URL pública del cintillo
- `Utilities::getPdfLogoUrl()` - URL pública del logo
- `Utilities::getPdfFirmaUrl()` - URL pública de la firma

### Todas las Configuraciones
- `Utilities::getPdfConfigs()` - Retorna un array con todas las configuraciones

---

## Ejemplo 1: En un Controlador que Genera PDF

```php
<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\Utilities;
use PDF;

class CertificadoController extends Controller
{
    public function generarPdf($id)
    {
        // Obtener datos del certificado
        $certificado = Certificado::find($id);
        
        // Obtener todas las configuraciones de PDF
        $pdfConfigs = Utilities::getPdfConfigs();
        
        // O pasar configuraciones individuales
        $data = [
            'certificado' => $certificado,
            'direccion' => Utilities::getPdfDireccion(),
            'telefono' => Utilities::getPdfTelefono(),
            'email' => Utilities::getPdfEmail(),
            'cintillo' => Utilities::getPdfCintilloPath(), // Ruta absoluta para PDF
            'logo' => Utilities::getPdfLogoPath(),
            'firma' => Utilities::getPdfFirmaPath(),
            'pie_pagina' => Utilities::getPdfPiePagina(),
        ];
        
        return PDF::loadView('certificado.pdf', $data)
            ->setPaper('A4', 'portrait')
            ->stream('certificado.pdf');
    }
}
```

---

## Ejemplo 2: En una Vista Blade (PDF)

```blade
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; }
        .header { text-align: center; margin-bottom: 20px; }
        .footer { position: fixed; bottom: 0; width: 100%; text-align: center; font-size: 10px; }
    </style>
</head>
<body>
    {{-- Cintillo en el header --}}
    @if($cintillo)
        <div class="header">
            <img src="{{ $cintillo }}" alt="Cintillo" style="max-width: 100%; height: auto;">
        </div>
    @endif

    {{-- Contenido del PDF --}}
    <div class="content">
        <h1>Certificado de Discapacidad</h1>
        <p>Número: {{ $certificado->numero }}</p>
        {{-- Más contenido --}}
    </div>

    {{-- Logo si existe --}}
    @if($logo)
        <div style="text-align: center; margin-top: 20px;">
            <img src="{{ $logo }}" alt="Logo" style="max-height: 80px;">
        </div>
    @endif

    {{-- Firma al final --}}
    @if($firma)
        <div style="text-align: right; margin-top: 50px;">
            <img src="{{ $firma }}" alt="Firma" style="max-height: 60px;">
        </div>
    @endif

    {{-- Pie de página --}}
    <div class="footer">
        @if($direccion)
            <p>{{ $direccion }}</p>
        @endif
        @if($telefono)
            <p>Teléfono: {{ $telefono }}</p>
        @endif
        @if($email)
            <p>Email: {{ $email }}</p>
        @endif
        @if($pie_pagina)
            <p>{{ $pie_pagina }}</p>
        @endif
    </div>
</body>
</html>
```

---

## Ejemplo 3: Usando getPdfConfigs() (Más Simple)

```php
// En el controlador
public function generarPdf($id)
{
    $certificado = Certificado::find($id);
    
    // Obtener todas las configuraciones de una vez
    $data = array_merge(
        ['certificado' => $certificado],
        Utilities::getPdfConfigs()
    );
    
    return PDF::loadView('certificado.pdf', $data)
        ->setPaper('A4', 'portrait')
        ->stream('certificado.pdf');
}
```

```blade
{{-- En la vista, usar directamente --}}
@if($cintillo_path)
    <img src="{{ $cintillo_path }}" alt="Cintillo">
@endif

<p>{{ $direccion }}</p>
<p>Tel: {{ $telefono }}</p>
```

---

## Ejemplo 4: En un Service Class

```php
<?php

namespace App\Services;

use App\Helpers\Utilities;
use Barryvdh\DomPDF\Facade\Pdf;

class CertificadoPdfService
{
    public function generatePdf($certificado)
    {
        // Obtener configuraciones
        $direccion = Utilities::getPdfDireccion();
        $cintillo = Utilities::getPdfCintilloPath();
        $firma = Utilities::getPdfFirmaPath();
        
        $data = [
            'certificado' => $certificado,
            'direccion' => $direccion,
            'cintillo' => $cintillo,
            'firma' => $firma,
        ];
        
        return Pdf::loadView('certificado.pdf', $data);
    }
}
```

---

## Notas Importantes

1. **Para PDFs**: Usa los métodos `*Path()` que retornan rutas absolutas del sistema de archivos
   - Ejemplo: `Utilities::getPdfCintilloPath()`

2. **Para Vistas Web**: Usa los métodos `*Url()` que retornan URLs públicas
   - Ejemplo: `Utilities::getPdfCintilloUrl()`

3. **Valores por defecto**: Todos los métodos aceptan un valor por defecto opcional
   - Ejemplo: `Utilities::getPdfDireccion('Dirección no configurada')`

4. **Verificar existencia**: Los métodos `*Path()` y `*Url()` retornan `null` si el archivo no existe, así que siempre verifica:
   ```blade
   @if($cintillo)
       <img src="{{ $cintillo }}" alt="Cintillo">
   @endif
   ```

---

## Ejemplo Completo: Actualizar un PDF Existente

Si tienes un PDF existente, simplemente agrega las configuraciones al array de datos:

```php
// ANTES
$data = [
    'certificado' => $certificado,
];

// DESPUÉS
$data = [
    'certificado' => $certificado,
    'direccion' => Utilities::getPdfDireccion(),
    'telefono' => Utilities::getPdfTelefono(),
    'email' => Utilities::getPdfEmail(),
    'cintillo' => Utilities::getPdfCintilloPath(),
    'logo' => Utilities::getPdfLogoPath(),
    'firma' => Utilities::getPdfFirmaPath(),
    'pie_pagina' => Utilities::getPdfPiePagina(),
];
```

Y en la vista, usa las variables normalmente:

```blade
@if(isset($cintillo) && $cintillo)
    <img src="{{ $cintillo }}" style="width: 100%;">
@endif

<div class="footer">
    @if(isset($direccion) && $direccion)
        <p>{{ $direccion }}</p>
    @endif
</div>
```




