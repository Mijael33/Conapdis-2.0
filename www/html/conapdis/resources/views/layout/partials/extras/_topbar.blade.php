{{-- Topbar --}}
<div class="topbar">
    @if(session()->has('impersonate_original_user'))
    <div class="topbar-item mr-3">
        <form method="POST" action="{{ route('impersonate.stop') }}" class="m-0">
            @csrf
            <button type="submit" class="btn btn-light-primary btn-sm">
                <i class="bi bi-arrow-left-circle"></i>
                Volver a {{ session('impersonate_original_name', 'mi sesión') }}
            </button>
        </form>
    </div>
    @endif

    {{-- Search --}}
    @if (config('layout.extras.search.display'))
    @if (config('layout.extras.search.layout') == 'offcanvas')
    <div class="topbar-item">
        <div class="btn btn-icon btn-clean btn-lg mr-1" id="kt_quick_search_toggle">
            {{ Metronic::getSVG("media/svg/icons/General/Search.svg", "svg-icon-xl svg-icon-primary") }}
        </div>
    </div>
    @else
    <div class="dropdown" id="kt_quick_search_toggle">
        {{-- Toggle --}}
        <div class="topbar-item" data-toggle="dropdown" data-offset="10px,0px">
            <div class="btn btn-icon btn-clean btn-lg btn-dropdown mr-1" aria-label="Abrir búsqueda" title="Abrir búsqueda">
                {{ Metronic::getSVG("media/svg/icons/General/Search.svg", "svg-icon-xl svg-icon-primary") }}
            </div>
        </div>

        {{-- Dropdown --}}
        <div class="dropdown-menu p-0 m-0 dropdown-menu-right dropdown-menu-anim-up dropdown-menu-lg">
            @include('layout.partials.extras.dropdown._search-dropdown')
        </div>
    </div>
    @endif
    @endif

    {{-- Notifications --}}
    @if (config('layout.extras.notifications.display'))
    @if (config('layout.extras.notifications.layout') == 'offcanvas')
    <div class="topbar-item">
        <div class="btn btn-icon btn-clean btn-lg mr-1 pulse pulse-primary" id="kt_quick_notifications_toggle">
            {{ Metronic::getSVG("media/svg/icons/Code/Compiling.svg", "svg-icon-xl svg-icon-primary") }}
            <span class="pulse-ring"></span>
        </div>
    </div>
    @else
    <div class="dropdown">
        {{-- Toggle --}}
        <div class="topbar-item" data-toggle="dropdown" data-offset="10px,0px">
            <div class="btn btn-icon btn-clean btn-dropdown btn-lg mr-1 pulse pulse-primary" aria-label="Abrir notificaciones" title="Abrir notificaciones">
                {{ Metronic::getSVG("media/svg/icons/Code/Compiling.svg", "svg-icon-xl svg-icon-primary") }}
                <span class="pulse-ring"></span>
            </div>
        </div>

        {{-- Dropdown --}}
        <div class="dropdown-menu p-0 m-0 dropdown-menu-right dropdown-menu-anim-up dropdown-menu-lg">
            <form>
                @include('layout.partials.extras.dropdown._notifications')
            </form>
        </div>
    </div>
    @endif
    @endif

    {{-- Quick Actions --}}
    @if (config('layout.extras.quick-actions.display'))
    @if (config('layout.extras.quick-actions.layout') == 'offcanvas'))
    <div class="topbar-item">
        <div class="btn btn-icon btn-clean btn-dropdown btn-lg mr-1" id="kt_quick_actions_toggle">
            {{ Metronic::getSVG("media/svg/icons/Media/Equalizer.svg", "svg-icon-xl svg-icon-primary") }}
        </div>
    </div>
    @else
    <div class="dropdown">
        {{-- Toggle --}}
        <div class="topbar-item" data-toggle="dropdown" data-offset="10px,0px">
            <div class="btn btn-icon btn-clean btn-dropdown btn-lg mr-1" aria-label="Abrir acciones rápidas" title="Abrir acciones rápidas">
                {{ Metronic::getSVG("media/svg/icons/Media/Equalizer.svg", "svg-icon-xl svg-icon-primary") }}
            </div>
        </div>

        {{-- Dropdown --}}
        <div class="dropdown-menu p-0 m-0 dropdown-menu-right dropdown-menu-anim-up dropdown-menu-lg">
            @include('layout.partials.extras.dropdown._quick-actions')
        </div>
    </div>
    @endif
    @endif

    {{-- My Cart --}}
    @if (config('layout.extras.cart.display'))
    <div class="dropdown">
        {{-- Toggle --}}
        <div class="topbar-item" data-toggle="dropdown" data-offset="10px,0px">
            <div class="btn btn-icon btn-clean btn-dropdown btn-lg mr-1" aria-label="Abrir carrito" title="Abrir carrito">
                {{ Metronic::getSVG("media/svg/icons/Shopping/Cart3.svg", "svg-icon-xl svg-icon-primary") }}
            </div>
        </div>

        {{-- Dropdown --}}
        <div class="dropdown-menu p-0 m-0 dropdown-menu-right dropdown-menu-xl dropdown-menu-anim-up">
            <form>
                @include('layout.partials.extras.dropdown._cart')
            </form>
        </div>
    </div>
    @endif

    {{-- Quick panel --}}
    @if (config('layout.header.topbar.quick-panel.display'))
    <div class="topbar-item">
        <div class="btn btn-icon btn-clean btn-lg mr-1" id="kt_quick_panel_toggle">
            {{ Metronic::getSVG("media/svg/icons/Layout/Layout-4-blocks.svg", "svg-icon-xl svg-icon-primary") }}
        </div>
    </div>
    @endif

    {{-- Languages --}}
    @if (config('layout.extras.languages.display'))
    <div class="dropdown">
        <div class="topbar-item" data-toggle="dropdown" data-offset="10px,0px">
            <div class="btn btn-icon btn-clean btn-dropdown btn-lg mr-1" aria-label="Seleccionar idioma" title="Seleccionar idioma">
                <img class="h-20px w-20px rounded-sm" src="{{ asset('media/svg/flags/226-united-states.svg') }}" alt="" />
            </div>
        </div>

        <div class="dropdown-menu p-0 m-0 dropdown-menu-anim-up dropdown-menu-sm dropdown-menu-right">
            @include('layout.partials.extras.dropdown._languages')
        </div>
    </div>
    @endif

    {{-- User --}}
    @if (config('layout.extras.user.display') && auth()->check() && auth()->user())
    @if (config('layout.extras.user.layout') == 'offcanvas')
    <div class="dropdown">
        {{-- Toggle --}}
        <div class="topbar-item" data-toggle="dropdown" data-offset="10px,0px">
            <div class="btn btn-icon w-auto btn-clean btn-dropdown d-flex align-items-center btn-lg px-2" aria-label="Abrir menú de usuario" title="Abrir menú de usuario">
                <span class="text-dark-50 font-weight-bolder font-size-base d-none d-md-inline mr-2">{{auth()->user()->first_name ?? " "}} {{auth()->user()->last_name ?? " "}}</span>
                <i class="flaticon2-down-arrow text-muted font-size-sm ml-1"></i>
            </div>
        </div>
        {{-- Dropdown --}}
        <div class="dropdown-menu p-0 m-0 dropdown-menu-right dropdown-menu-anim-up dropdown-menu-lg p-0" style="min-width: 250px;">
            @include('layout.partials.extras.dropdown._user')
        </div>
    </div>
    @else
    <div class="dropdown">
        {{-- Toggle --}}
        <div class="topbar-item" data-toggle="dropdown" data-offset="10px,0px">
            <div class="btn btn-icon w-auto btn-clean btn-dropdown d-flex align-items-center btn-lg px-2" aria-label="Abrir menú de usuario" title="Abrir menú de usuario">
                <span class="text-dark-50 font-weight-bolder font-size-base d-none d-md-inline mr-2">{{auth()->user()->first_name ?? " "}} {{auth()->user()->last_name ?? " "}}</span>
                <i class="flaticon2-down-arrow text-muted font-size-sm ml-1"></i>
            </div>
        </div>
        {{-- Dropdown --}}
        <div class="dropdown-menu p-0 m-0 dropdown-menu-right dropdown-menu-anim-up dropdown-menu-lg p-0" style="min-width: 250px;">
            @include('layout.partials.extras.dropdown._user')
        </div>
    </div>
    @endif
    @endif
</div>