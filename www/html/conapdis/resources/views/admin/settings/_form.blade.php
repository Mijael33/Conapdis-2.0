@csrf
<div class="mb-3">
  <label class="form-label">Clave</label>
  <input type="text" name="setting_key" class="form-control" value="{{ old('setting_key', $setting->setting_key ?? '') }}" required>
  @error('setting_key')<div class="text-danger small">{{ $message }}</div>@enderror
</div>
@php
  $keyCurrent = old('setting_key', $setting->setting_key ?? '');
  $isSensitive = $keyCurrent ? preg_match('/(^|\\.)secret($|\\.)|(^|\\.)token($|\\.)|(^|\\.)password($|\\.)|^app\\.key$/i', (string)$keyCurrent) : false;
  $val = old('setting_value', $setting->setting_value ?? '');
  $isEncrypted = is_string($val) && str_starts_with($val, '{ENC}');
@endphp
<div class="mb-3">
  <label class="form-label">Valor</label>
  @if($isSensitive)
    <input type="password" name="setting_value" class="form-control" value="" placeholder="Ingrese valor (opcional)">
    <small class="text-muted d-block">Se guarda cifrado automáticamente. Deje vacío para mantener el valor actual.</small>
  @else
    <textarea name="setting_value" class="form-control" rows="4" placeholder="Texto o JSON">{{ $isEncrypted ? '' : $val }}</textarea>
    <small class="text-muted">Puede pegar texto simple o JSON.</small>
  @endif
  @error('setting_value')<div class="text-danger small">{{ $message }}</div>@enderror
</div>
<div>
  <button class="btn btn-primary">Guardar</button>
  <a href="{{ route('admin.settings.index') }}" class="btn btn-light">Cancelar</a>
</div>
