<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" {{ Metronic::printAttrs('html') }} {{ Metronic::printClasses('html') }}>

<head>
    <meta charset="utf-8" />

    {{-- Title Section --}}
    <title>{{-- {{ config('app.name') }} --}} @yield('title', $page_title ?? '')</title>

    {{-- Meta Data --}}
    <meta name="description" content="@yield('page_description', $page_description ?? '')" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />

    {{-- Favicon --}}
    <link rel="shortcut icon" href="/images/favicon.ico" />

    {{-- Fonts --}}
    {{ Metronic::getGoogleFontsInclude() }}

    {{-- Global Theme Styles (used by all pages) --}}
    @foreach(config('layout.resources_out.css') as $style)
    <link href="{{ config('layout.self.rtl') ? asset(Metronic::rtlCssPath($style)) : asset($style) }}" rel="stylesheet" type="text/css" />
    @endforeach

    {{-- Layout Themes (used by all pages) --}}
    @foreach (Metronic::initThemes() as $theme)
    <link href="{{ config('layout.self.rtl') ? asset(Metronic::rtlCssPath($theme)) : asset($theme) }}" rel="stylesheet" type="text/css" />
    @endforeach

    <link href="{{ asset('plugins/custom/datatables/datatables.bundle.css') }}" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="{{asset('css/custom.css')}}">
    <link rel="stylesheet" href="{{ asset('css/custom-starter/jquery.feedback.min.css') }}" />
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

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
            background-color: #1BC5BD;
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

        /* .modal {
            height: 580px;
            position: fixed;
            top: 10%;
            left: 50%;
            z-index: 1050;
            width: 560px;
            margin-left: -280px;
            background-color: #fff;
            border: 1px solid #999;
            border: 1px solid rgba(0, 0, 0, 0.3);
            *border: 1px solid #999;
            -webkit-border-radius: 6px;
            -moz-border-radius: 6px;
            border-radius: 6px;
            outline: 0;
            -webkit-box-shadow: 0 3px 7px rgb(0 0 0 / 30%);
            -moz-box-shadow: 0 3px 7px rgba(0, 0, 0, 0.3);
            box-shadow: 0 3px 7px rgb(0 0 0 / 30%);
            -webkit-background-clip: padding-box;
            -moz-background-clip: padding-box;
            background-clip: padding-box;
        } */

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

      
    </style>
    {{-- Includable CSS --}}
    @yield('styles')
</head>

<body {{ Metronic::printAttrs('body') }} {{ Metronic::printClasses('body') }}>
    <!--  cookie consent -->

    <!-- endcookies -->
    @if (config('layout.page-loader.type') != '')
    @include('layout.partials._page-loader')
    @endif

    @include('layout.base._layout_out')
    <a href="#" id="feedback" class="float">
        <i class="far fa-comment-alt my-float"></i>
    </a>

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
    <script src="/js/select2.js"></script>
    <script src="{{ asset('plugins/custom/datatables/datatables.bundle.js') }}" type="text/javascript"></script>
    <script src="{{ asset('js/custom-starter/chart.js') }}" type="text/javascript"></script>
    <script src="{{ asset('js/jquery-loading-overlay/dist/loadingoverlay.min.js') }}" type="text/javascript"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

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


        function parse(j) {
            return JSON.parse(j)
        }

        $(document).on('click', '.delete-btn', function(e) {
            e.preventDefault();
            e.preventDefault();
            $this = $(this);
            Swal.fire({
                title: '¿Estás seguro?',
                text: "Esta acción no se puede deshacer",
                icon: 'warning',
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
    <script src="https://cdn.jsdelivr.net/npm/vue/dist/vue.js"></script>
    <script src="https://unpkg.com/axios/dist/axios.min.js"></script>
    <script src="https://unpkg.com/vuejs-datepicker"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.3/jquery.validate.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


    <script>
        Vue.prototype.$http = window.axios;
    </script>
    <script src="{{ asset('js/functions.js') }}"></script>
    @yield('scripts')

</body>

</html>