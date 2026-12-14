{{-- Header --}}
<div id="kt_header" class="header {{ Metronic::printClasses('header', false) }}" {{ Metronic::printAttrs('header') }}>

    {{-- Container --}}
    <div class="container-fluid d-flex align-items-center justify-content-between">
        @if (config('layout.header.self.display'))

        {{-- Header Menu --}}
        <div class="header-menu-wrapper header-menu-wrapper-left" id="kt_header_menu_wrapper">
            @if(config('layout.aside.self.display') == false)
            <div class="header-logo">
                <a href="{{ url('/') }}">
                    <img alt="Logo" src="{{ asset('images/logo.png') }}" style="max-height: 40px" />
                </a>
            </div>
            @endif

            <div id="kt_header_menu" class="header-menu header-menu-mobile {{ Metronic::printClasses('header_menu', false) }}" {{ Metronic::printAttrs('header_menu') }}>
                <ul class="menu-nav {{ Metronic::printClasses('header_menu_nav', false) }}">
                    <!-- ACA ESTABA EL MENU ACA SE DEBE INCLUIR -->
                    <li class="d-lg-none menu-item ">
                        <a class="menu-link" href="{{ route('logout') }}"
                            onclick="event.preventDefault();
                                         document.getElementById('logout-form').submit();">
                            {{ __('Salir') }}
                        </a>

                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                    </li>
                </ul>
            </div>
        </div>

        @else
        <div></div>
        @endif

        @include('layout.partials.extras._topbar')
    </div>
</div>