<!DOCTYPE html>
<html lang="en">

<head>
    <!-- ========== Meta Tags ========== -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Anaton - SaaS Landing Page Template">

    <!-- ========== Page Title ========== -->
    <title>Presentación CONAPDIS</title>

    <!-- ========== Favicon Icon ========== -->
    <link rel="shortcut icon" href="{{ asset('assets/pre/img/favicon.ico') }}" type="image/x-icon">

    <!-- ========== Start Stylesheet ========== -->
    <link href="{{ asset('assets/pre/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/pre/css/font-awesome.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/pre/css/themify-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/pre/css/elegant-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/pre/css/flaticon-set.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/pre/css/magnific-popup.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/pre/css/swiper-bundle.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/pre/css/animate.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/pre/css/validnavs.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/pre/css/helper.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/pre/css/unit-test.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/pre/css/style.css') }}" rel="stylesheet">
  
    <!-- ========== End Stylesheet ========== -->

</head>

<body class="secondary">

    @include('presentacion.partials.preloader')

    <!-- Header -->
    <header>
       @include('presentacion.partials.header')
    </header>

    <!-- Start Banner Area -->
    <div class="banner-style-two-area text-light overflow-hidden" style="background-image: url({{ asset('assets/pre/img/shape/6.png') }});">
        @include('presentacion.partials.banner')
    </div>
    <!-- End Banner -->

    <!-- Start Process -->
    <div class="process-style-onea-rea default-padding-bottom pt-md-120 pt-xs-50" style="background-image: url({{ asset('assets/pre/img/shape/25.png') }});">
        @include('presentacion.partials.process')
    </div>
    <!-- End Process -->
    <!-- Code Gestion -->
    @include('presentacion.partials.gestion')
    <!-- end code -->

    <!-- Code Fiscalizacion -->
    @include('presentacion.partials.fiscalizacion')
    <!-- end code -->

    <!-- Code Fiscalizacion -->
    @include('presentacion.partials.tecnologia')
    <!-- end code -->

    <!-- code certificacion -->
    @include('presentacion.partials.certificacion')
    <!-- End Feature -->
     <!-- end code -->
    
    @include('presentacion.partials.autenticacion')

    @include('presentacion.partials.script')

</body>
</html>
