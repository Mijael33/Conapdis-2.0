@if(config('layout.self.layout') == 'blank')
<div class="d-flex flex-column flex-root">
    @yield('content')
</div>
@else

@include('layout.base._header-mobile')

<div class="d-flex flex-column flex-root">
    <div class="d-flex flex-row flex-column-fluid page">

        <div class="d-flex flex-column flex-row-fluid wrapper" id="kt_wrapper">

            @include('layout.base._header_out')

            <div class="content {{ Metronic::printClasses('content', false) }} d-flex flex-column flex-column-fluid" id="kt_content">

                @if(config('layout.subheader.display'))
                @if(array_key_exists(config('layout.subheader.layout'), config('layout.subheader.layouts')))
                @include('layout.partials.subheader._'.config('layout.subheader.layout'))
                @else
                @include('layout.partials.subheader._'.array_key_first(config('layout.subheader.layouts')))
                @endif
                @endif

                @include('layout.base._content')
            </div>


        </div>
    </div>
</div>

@endif