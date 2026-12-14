@if(auth()->check() && auth()->user())
@if (config('layout', 'extras/user/dropdown/style') == 'light')
    {{-- Header --}}
    <div class="d-flex align-items-center p-8 rounded-top">
        {{-- Symbol --}}
        <div class="symbol symbol-md bg-light-primary mr-3 flex-shrink-0">
            @if(auth()->user()->avatar)
                <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt=""/>
            @else
                <span class="symbol-label text-primary font-weight-bold font-size-h4">
                    {{ strtoupper(substr(auth()->user()->first_name ?? 'U', 0, 1)) }}
                </span>
            @endif
        </div>

        {{-- Text --}}
        <div class="text-dark m-0 flex-grow-1 mr-3 font-size-h5">
            {{ auth()->user()->first_name ?? '' }} {{ auth()->user()->last_name ?? '' }}
        </div>
    </div>
    <div class="separator separator-solid"></div>
@else
    {{-- Header --}}
    <div class="d-flex align-items-center justify-content-between flex-wrap p-8 bgi-size-cover bgi-no-repeat rounded-top" style="background-image: url('{{ asset('media/misc/bg-1.jpg') }}')">
        <div class="d-flex align-items-center mr-2">
            {{-- Symbol --}}
            <div class="symbol bg-white-o-15 mr-3">
                @if(auth()->user()->avatar)
                    <span class="symbol-label">
                        <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="" class="w-100 h-100 rounded-circle"/>
                    </span>
                @else
                    <span class="symbol-label text-success font-weight-bold font-size-h4">
                        {{ strtoupper(substr(auth()->user()->first_name ?? 'U', 0, 1)) }}
                    </span>
                @endif
            </div>

            {{-- Text --}}
            <div class="text-white m-0 flex-grow-1 mr-3 font-size-h5">
                {{ auth()->user()->first_name ?? '' }} {{ auth()->user()->last_name ?? '' }}
            </div>
        </div>
    </div>
@endif
@else
    {{-- Usuario no autenticado --}}
    <div class="d-flex align-items-center p-8 rounded-top">
        <div class="text-dark m-0 flex-grow-1 mr-3 font-size-h5">
            Usuario no autenticado
        </div>
    </div>
@endif

{{-- Nav --}}
<div class="navi navi-spacer-x-0 pt-5">
    {{-- Item --}}
    <a href="{{ route('profile.password.edit') }}" class="navi-item px-8">
        <div class="navi-link">
            <div class="navi-icon mr-2">
                <i class="flaticon2-lock text-primary"></i>
            </div>
            <div class="navi-text">
                <div class="font-weight-bold">
                    Cambiar Contraseña
                </div>
                <div class="text-muted">
                    Actualizar contraseña de acceso
                </div>
            </div>
        </div>
    </a>

    {{-- Footer --}}
    <div class="navi-separator mt-3"></div>
    <div class="navi-footer px-8 py-5">
        <a href="{{ route('logout') }}" 
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();" 
           class="btn btn-light-primary font-weight-bold">
            Cerrar Sesión
        </a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
        </form>
    </div>
</div>
