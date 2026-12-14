@php
    $path = $src ?? ($path ?? null);
@endphp
@if($path)
    @php
        $manifest = public_path('mix-manifest.json');
        $useMix = file_exists($manifest);
    @endphp
    <script src="{{ $useMix ? mix($path) : asset($path) }}"></script>
@else
    <!-- mix_script: missing src/path -->
@endif
