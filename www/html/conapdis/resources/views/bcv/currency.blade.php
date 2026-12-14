@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Consultar valor de moneda BCV</h2>
    <form method="POST" action="{{ route('bcv.currency.value') }}">
        @csrf
        <div class="form-group">
            <label for="currency">Moneda (ej: dolar, euro, yuan, lira, rublo):</label>
            <select name="currency" id="currency" required>
                <option value="dolar" {{ $currency == 'dolar' ? 'selected' : '' }}>Dólar</option>
                <option value="euro" {{ $currency == 'euro' ? 'selected' : '' }}>Euro</option>
                <option value="yuan" {{ $currency == 'yuan' ? 'selected' : '' }}>Yuan</option>
                <option value="lira" {{ $currency == 'lira' ? 'selected' : '' }}>Lira</option>
                <option value="rublo" {{ $currency == 'rublo' ? 'selected' : '' }}>Rublo</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Consultar</button>
    </form>
    @isset($value)
        <div class="alert alert-info mt-3">
            Valor de la moneda <strong>{{ $currency }}</strong>: <strong>{{ $value }}</strong>
        </div>
    @endisset
</div>
@endsection

