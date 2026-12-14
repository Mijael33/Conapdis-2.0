<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" {{ Metronic::printAttrs('html') }} {{ Metronic::printClasses('html') }}>

<head>
    <meta charset="utf-8" />

    {{-- Title Section --}}
    <title>
        @hasSection('title')
            @yield('title')
        @elseif(!empty($page_title))
            {{ $page_title }}
        @else
            {{ config('app.name', 'CONAPDIS') }}
        @endif
    </title>

    {{-- Meta Data --}}
    <meta name="description" content="@yield('page_description', $page_description ?? '')" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />

    {{-- Favicon --}}
    <link rel="shortcut icon" href="/images/favicon.ico" />


    {{-- Fonts --}}
    {{ Metronic::getGoogleFontsInclude() }}

    {{-- Global Theme Styles (used by all pages) --}}
    @foreach(config('layout.resources.css') as $style)
    <link href="{{ config('layout.self.rtl') ? asset(Metronic::rtlCssPath($style)) : asset($style) }}" rel="stylesheet" type="text/css" />
    @endforeach

    {{-- Layout Themes (used by all pages) --}}
    @foreach (Metronic::initThemes() as $theme)
    <link href="{{ config('layout.self.rtl') ? asset(Metronic::rtlCssPath($theme)) : asset($theme) }}" rel="stylesheet" type="text/css" />
    @endforeach

    <link href="{{ asset('plugins/custom/datatables/datatables.bundle.css') }}" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="{{asset('css/custom.css')}}">
    <link rel="stylesheet" href="{{ asset('css/custom-starter/jquery.feedback.min.css') }}" />
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2-bootstrap-5-theme/1.3.0/src/_multiple.scss" integrity="sha512-z/90a5SWiu4MWVelb5+ny7sAayYUfMmdXKEAbpj27PfdkamNdyI3hcjxPxkOPbrXoKIm7r9V2mElt5f1OtVhqA==" crossorigin="anonymous" referrerpolicy="no-referrer" /> -->
    <!-- Styles -->

    <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.rtl.min.css" /> -->

    <!-- Scripts -->

    <style>
        ._back {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
        }

        .form-control.valid {
            border-color: green;
        }

        .form-control.invalid {
            border-color: red;
        }

        .float {
            position: fixed;
            width: 60px;
            height: 60px;
            bottom: 40px;
            right: 40px;
            background-color: #0f766e; /* darker teal for better contrast */
            color: #FFF;
            border-radius: 50px;
            text-align: center;
            box-shadow: 2px 2px 3px #999;
        }

        .my-float {
            margin-top: 18px;
            color: white;
            font-size: 30px;
        }
        .input-block-level {
            display: block;
            width: 100%;
            height: 250px;
            padding: 0.65rem 1rem;
            font-size: 1rem;
            font-weight: 400;
            line-height: 1.5;
            color: #464E5F;
            background-color: #ffffff;
            background-clip: padding-box;
            border: 1px solid #E5EAEE;
            border-radius: 0.42rem;
            box-shadow: none;
            transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        }

        .label-info {
            width: 100% !important;
            border-radius: 10px;
        }

        .well {
            margin-top: 20px;
        }

        /* Floating button to exit impersonation on mobile/tablet */
        .impersonate-fab {
            position: fixed;
            bottom: 110px; /* keep clear of the feedback button */
            right: 20px;
            z-index: 1050;
            display: none; /* visible only on smaller screens */
        }
        .impersonate-fab .btn {
            color: #ffffff !important;
            background-color: #bf5a05 !important;
            border-color: #bf5a05 !important;
        }
        /* Impersonate action button in tables */
        .impersonate-btn.btn,
        .btn.impersonate-btn {
            color: #ffffff !important;
            background-color: #bf5a05 !important;
            border-color: #bf5a05 !important;
        }
        @media (max-width: 991.98px) { /* bootstrap lg breakpoint */
            .impersonate-fab { display: block; }
        }

     
    </style>
    {{-- Includable CSS --}}
    @yield('styles')
</head>

<body {{ Metronic::printAttrs('body') }} {{ Metronic::printClasses('body') }}>
    <a href="#main-content" class="visually-hidden-focusable" style="position:absolute;left:-9999px;top:auto;width:1px;height:1px;overflow:hidden;">Saltar al contenido principal</a>
    <!--  cookie consent -->
    @php
        {{ Utilities::set('1', 'cintillo_naval.png'); }}
    @endphp
    <!-- endcookies -->
    @if (config('layout.page-loader.type') != '')
    @include('layout.partials._page-loader')
    @endif

    @include('layout.base._layout')
    @if(session()->has('impersonate_original_user'))
        <form method="POST" action="{{ route('impersonate.stop') }}" class="impersonate-fab d-lg-none" title="Volver a {{ session('impersonate_original_name', 'mi sesión') }}">
            @csrf
            <button type="submit" class="btn btn-lg rounded-circle shadow" aria-label="Volver a {{ session('impersonate_original_name', 'mi sesión') }}">
                <i class="bi bi-arrow-left-circle" aria-hidden="true"></i>
            </button>
        </form>
    @endif
   <!--  <a href="#" id="feedback" class="float" aria-label="Enviar comentarios" role="button" title="Enviar comentarios">
        <i class="far fa-comment-alt my-float" aria-hidden="true"></i>
    </a> -->
        @include('partials.sentry')
    <script>
        var KTAppSettings = {}

        KTAppSettings = <?= json_encode(config('layout.js')) ?>;
        // !!json_encode(config('layout.js')) !!

        //console.log(KTAppSettings); 
    </script>


    @foreach(config('layout.resources.js') as $script)
    <script src="{{ asset($script) }}" type="text/javascript"></script>
    @endforeach
    {{-- Feedback Plugin --}}
    <script src="{{ asset('js/custom-starter/jquery.feedback-copy.min.js') }}"></script>
    <script src="{{ asset('js/custom-starter/html2canvas.min.js') }}"></script>


    {{-- vendors --}}
    <script src="{{ asset('plugins/custom/datatables/datatables.bundle.js') }}" type="text/javascript"></script>
    <script src="{{ asset('js/custom-starter/chart.js') }}" type="text/javascript"></script>
    <script src="{{ asset('js/jquery-loading-overlay/dist/loadingoverlay.min.js') }}" type="text/javascript"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.inputmask/5.0.7/jquery.inputmask.min.js"></script>
    
    <script src="{{ asset('js/main.js') }}"></script>
    <script>
        var $urlBase = "{{URL::to('/')}}";
    </script>

    {{-- Includable JS --}}

    <form method="post" id="delete-hidden-form" style="display: none;">
        <input type="hidden" name="_method" value="DELETE" />
        @csrf
    </form>
    
    <script>
        CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');
        const token_ = '{{ csrf_token() }}'

    @php
        // Prepare safe role and permissions payloads for the JS layer.
        $roleObj = auth()->check() ? auth()->user()->role : null;
        $permissionsNames = [];
        $permissionsTitles = [];
        if ($roleObj && $roleObj->permissions) {
            $permissionsNames = $roleObj->permissions->pluck('name')->all();
            $permissionsTitles = $roleObj->permissions->pluck('title')->all();
        }
    @endphp

    // role can be null or an object; output as JSON (object or null)
    const role = {!! $roleObj ? $roleObj->toJson() : 'null' !!};
    // permissions as JS arrays (will be real arrays, not strings)
    window.permissionsUser = {!! json_encode($permissionsNames) !!};
    window.permissionsUserSlugs = {!! json_encode($permissionsTitles) !!};

        /* ACA ESTA LA LINEA DE PERMISSIONS */
    // rolesUser expects a parsed role object and permissions; ensure parse accepts both
    window.rolesUser = (typeof role === 'string') ? (function(){ try{ return JSON.parse(role); }catch(e){ return null; }})() : role;
    window.isSuperAdmin = {!! (auth()->check() && optional(auth()->user()->role)->slug === 'super_admin') ? 'true' : 'false' !!}
    window.currentUserId = {!! auth()->check() ? auth()->id() : 'null' !!}

        function parse(j) {
            // Accept either a JSON string or an already-parsed object/array.
            if (typeof j === 'string') {
                try { return JSON.parse(j); } catch (e) { return j }
            }
            return j;
        }

        $(document).on('click', '.delete-btn', function(e) {
            e.preventDefault();
            e.preventDefault();
            $this = $(this);
            Swal.fire({
                title: '¿Estás seguro?',
                text: "Esta acción no se puede deshacer",
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí',
                cancelButtonText: 'No'
            }).then((result) => {
                if (result.value) {
                    $this.closest("form").submit();
                }
            })
        });


        $(".datepicker-past").datepicker({
            format: 'yyyy-mm-dd',
            endDate: '0d'
        });
        $(".datepicker").datepicker({
            format: 'yyyy-mm-dd',
            endDate: '0d',
            orientation: 'bottom'
        });
        $(".datepicker-future").datepicker({
            format: 'yyyy-mm-dd',
            startDate: '0d'
        });
    </script>
    <script src="https://malsup.github.io/jquery.form.js"></script>
    {{-- Use Vue production build in production to avoid dev warnings and improve performance --}}
    @env('production')
    <script src="https://cdn.jsdelivr.net/npm/vue@2/dist/vue.min.js"></script>
    @else
    <script src="https://cdn.jsdelivr.net/npm/vue@2/dist/vue.js"></script>
    @endenv
    <script src="https://unpkg.com/axios/dist/axios.min.js"></script>
    <script src="https://unpkg.com/vuejs-datepicker"></script>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.3/jquery.validate.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    

    <script>
        if (window.Vue) {
            window.Vue.prototype.$http = window.axios;
        }
    </script>
    <script src="{{ asset('js/functions.js') }}"></script>

  

    @yield('scripts')
    @stack('scripts')

    <script>
    // Accessibility helper: ensure buttons/links have a discernible name
    (function(){
        try{
            var els = document.querySelectorAll('a, button');
            els.forEach(function(el){
                var hasText = (el.textContent||'').trim().length > 0;
                var hasAria = el.hasAttribute('aria-label') || el.hasAttribute('aria-labelledby');
                if(!hasText && !hasAria){
                    var t = el.getAttribute('title');
                    if(t && t.trim()){
                        el.setAttribute('aria-label', t.trim());
                    } else if(el.tagName === 'A' && el.classList.contains('btn') && el.classList.contains('btn-icon')){
                        // Icon-only anchor buttons (e.g., dropdown toggles)
                        var label = (el.getAttribute('data-toggle') === 'dropdown') ? 'Abrir menú' : 'Acción';
                        el.setAttribute('aria-label', label);
                        el.setAttribute('role', 'button');
                    }
                }
            });
        }catch(e){}
    })();
    </script>

</body>

</html>