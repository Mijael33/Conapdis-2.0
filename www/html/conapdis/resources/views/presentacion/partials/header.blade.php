 <nav class="navbar mobile-sidenav navbar-sticky navbar-default validnavs navbar-fixed white no-background">
            <div class="container d-flex justify-content-between align-items-center">
                <div class="navbar-header">
                    <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#navbar-menu">
                        <i class="fa fa-bars"></i>
                    </button>
                    <a class="navbar-brand" href="#">
                        <img src="{{ asset('assets/pre/img/logo-light.png') }}" class="logo logo-display" alt="Logo">
                        <img src="{{ asset('assets/pre/img/logo-blue.png') }}" class="logo logo-scrolled" alt="Logo">
                    </a>
                </div>
                <div class="collapse navbar-collapse" id="navbar-menu">
                    <img src="{{ asset('assets/pre/img/logo.png') }}" alt="Logo">
                    <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#navbar-menu">
                        <i class="fa fa-times"></i>
                    </button>
                    <ul class="nav navbar-nav navbar-center" data-in="fadeInDown" data-out="fadeOutUp">
                        <li class="dropdown"><a href="#home" data-toggle="dropdown">Inicio</a></li>
                        <li class="dropdown"><a href="#gestion" data-toggle="dropdown">Gestión</a></li>
                        <li class="dropdown"><a href="#fiscalizacion" data-toggle="dropdown">Fiscalización</a></li>
                        <li class="dropdown"><a href="#certificacion" data-toggle="dropdown">Registro y Certificación</a></li>
                        <li class="dropdown"><a href="#tecnologia" data-toggle="dropdown">Tecnología</a></li>
                        <li class="dropdown"><a href="#autenticacion" data-toggle="dropdown">Autenticación en 2 Pasos</a></li>
                    </ul>
                </div>
                <div class="attr-right"><div class="attr-nav"></div><div class="overlay-screen"></div></div>
            </div>
        </nav>