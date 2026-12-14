@php
    // Blade partial para embeber imágenes en correos
    // Parámetros:
    // - name: string (opcional) nombre de archivo
    // - candidates: array<string> (opcional) lista de nombres alternativos
    // - pathPrefix: string (opcional) prefijo, por defecto 'images'
    // - alt, width, height, style, class: atributos HTML opcionales

    $names = [];
    if (!empty($name)) {
        $names[] = $name;
    }
    if (!empty($candidates) && is_array($candidates)) {
        $names = array_merge($names, $candidates);
    }
    $prefix = isset($pathPrefix) && $pathPrefix !== '' ? trim($pathPrefix, '/').'/': 'images/';
    $src = null;
    foreach ($names as $n) {
        $n = ltrim($n, '/');
        $abs = public_path($prefix.$n);
        if (file_exists($abs)) {
            $src = isset($message) ? $message->embed($abs) : asset($prefix.$n);
            break;
        }
    }
@endphp
@if(!empty($src))
    <img src="{{ $src }}"
         @if(!empty($alt)) alt="{{ $alt }}" @endif
         @if(!empty($width)) width="{{ $width }}" @endif
         @if(!empty($height)) height="{{ $height }}" @endif
         @if(!empty($style)) style="{{ $style }}" @endif
         @if(!empty($class)) class="{{ $class }}" @endif
    >
@endif
