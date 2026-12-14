{{-- Aside --}}

@php
$kt_logo_image = 'logo.png';
@endphp

@if (config('layout.brand.self.theme') === 'light')
@php $kt_logo_image = 'logo.png' @endphp
@elseif (config('layout.brand.self.theme') === 'dark')
@php $kt_logo_image = 'logo.png' @endphp
@endif

<div class="aside aside-left {{ Metronic::printClasses('aside', false) }} d-flex flex-column flex-row-auto" id="kt_aside">

    {{-- Brand --}}
    <div class="brand flex-column-auto {{ Metronic::printClasses('brand', false) }}" id="kt_brand">
        <div class="brand-logo">
            <a href="{{ url('/') }}">
                <img alt="{{ config('app.name') }}" src="{{ asset('images/logo.png') }}" style="max-height: 64px" />
            </a>
        </div>

        @if (config('layout.aside.self.minimize.toggle'))
        <button class="brand-toggle btn btn-sm px-0" id="kt_aside_toggle" aria-label="Alternar barra lateral" title="Alternar barra lateral">
            {{ Metronic::getSVG("media/svg/icons/Navigation/Angle-double-left.svg", "svg-icon-xl") }}
        </button>
        @endif

    </div>

    {{-- Aside menu --}}
    <div class="aside-menu-wrapper flex-column-fluid" id="kt_aside_menu_wrapper">

        @if (config('layout.aside.self.display') === false)
        <div class="header-logo">
            <a href="{{ url('/') }}">
                <img alt="{{ config('app.name') }}" src="{{ asset('images/logo.png') }}" />
            </a>
        </div>
        @endif

        <div id="kt_aside_menu" class="aside-menu my-4 {{ Metronic::printClasses('aside_menu', false) }}" data-menu-vertical="1" {{ Metronic::printAttrs('aside_menu') }}>
            
            <ul class="menu-nav {{ Metronic::printClasses('aside_menu_nav', false) }}">
                {!! Menu::renderMenu() !!}
                <li class="d-lg-none menu-item ">
                    <a class="menu-link" style="color:#9a9cae;" href="{{ route('logout') }}"
                        onclick="event.preventDefault();
                                 document.getElementById('logout-form').submit();"><i class="menu-icon fas fa-sign-out-alt text-warning"></i>
                        {{ __('Salir') }}
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                </li>
            </ul>
        </div>
    </div>

</div>