{{-- Extends layout --}}
@extends('layout.default')
@section('title',__($_title))
{{-- Content --}}
@section('content')
<div class="card">
    <div class="card-body">
        <div class="row">

        </div>
        <div class="row">
            <div class="col-md-12">
                <table class="display table table-striped table-bordered" style="width:100%">

                </table>
            </div>
        </div>
    </div>
</div>

@endsection

{{-- Styles Section --}}
@section('styles')

@endsection

{{-- Scripts Section --}}
@section('scripts')

<script>
    const url = '{{url($_module_route)}}'
    const token = '{{ csrf_token() }}'
    const user_id = '{{ $userId }}'
</script>
<script src="{{ asset('js/modules/gestion/attentions.js') }}"></script>
@endsection