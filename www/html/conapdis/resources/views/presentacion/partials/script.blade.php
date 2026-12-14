  <!-- jQuery Frameworks -->
    <script src="{{ asset('assets/pre/js/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ asset('assets/pre/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/pre/js/jquery.appear.js') }}"></script>
    <script src="{{ asset('assets/pre/js/jquery.easing.min.js') }}"></script>
    <script src="{{ asset('assets/pre/js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('assets/pre/js/modernizr.custom.13711.js') }}"></script>
    <script src="{{ asset('assets/pre/js/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('assets/pre/js/wow.min.js') }}"></script>
    <script src="{{ asset('assets/pre/js/progress-bar.min.js') }}"></script>
    <script src="{{ asset('assets/pre/js/circle-progress.js') }}"></script>
    <script src="{{ asset('assets/pre/js/isotope.pkgd.min.js') }}"></script>
    <script src="{{ asset('assets/pre/js/imagesloaded.pkgd.min.js') }}"></script>
    <script src="{{ asset('assets/pre/js/jquery.nice-select.min.js') }}"></script>
    <script src="{{ asset('assets/pre/js/count-to.js') }}"></script>
    <script src="{{ asset('assets/pre/js/jquery.scrolla.min.js') }}"></script>
    <script src="{{ asset('assets/pre/js/YTPlayer.min.js') }}"></script>
    <script src="{{ asset('assets/pre/js/TweenMax.min.js') }}"></script>
    <script src="{{ asset('assets/pre/js/validnavs.js') }}"></script>
    <script src="{{ asset('assets/pre/js/main.js') }}"></script>

    <!-- Image preview modal (modern) -->
    <style>
    .thumb img{cursor:zoom-in;transition:transform .18s ease}
    .thumb img:active{transform:scale(.98)}
    #image-modal{display:none;position:fixed;inset:0;z-index:11000;align-items:center;justify-content:center;padding:24px}
    #image-modal.open{display:flex}
    #image-modal .im-backdrop{position:absolute;inset:0;background:rgba(0,0,0,0.65);backdrop-filter:blur(6px);-webkit-backdrop-filter:blur(6px)}
    #image-modal .im-panel{position:relative;z-index:2;max-width:1100px;width:100%;max-height:90vh;background:#0f1720;border-radius:12px;padding:18px;box-shadow:0 18px 40px rgba(2,6,23,0.6);display:flex;align-items:center;justify-content:center;transition:transform .22s cubic-bezier(.2,.9,.2,1),opacity .18s ease;transform:translateY(6px) scale(.98);opacity:0}
    #image-modal.open .im-panel{transform:translateY(0) scale(1);opacity:1}
    #image-modal .im-figure{margin:0;display:flex;flex-direction:column;align-items:center;gap:10px;width:100%}
    #image-modal .im-img{display:block;max-width:100%;max-height:78vh;object-fit:contain;border-radius:8px}
    #image-modal .im-caption{color:#cbd5e1;font-size:14px;max-width:95%;text-align:center;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
    #image-modal .im-close{position:absolute;right:10px;top:10px;width:42px;height:42px;border-radius:10px;border:0;background:rgba(255,255,255,0.95);color:#0b1220;font-size:20px;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;box-shadow:0 6px 18px rgba(2,6,23,0.35);transition:transform .12s ease,opacity .12s ease}
    #image-modal .im-close:active{transform:scale(.96)}
    @media (max-width:640px){#image-modal .im-panel{padding:12px;border-radius:10px}#image-modal .im-close{width:40px;height:40px;right:8px;top:8px}#image-modal .im-caption{font-size:13px}}
    </style>

    <div id="image-modal" class="image-modal" aria-hidden="true">
        <div class="im-backdrop" role="button" aria-label="Cerrar vista previa"></div>
        <div class="im-panel" role="dialog" aria-modal="true" aria-label="Vista previa de imagen">
            <figure class="im-figure">
                <img class="im-img" src="" alt="">
                <figcaption class="im-caption" aria-hidden="false"></figcaption>
            </figure>
        </div>
    </div>

    <!-- Botón flotante "Ir arriba" -->
    <button id="btn-back-to-top" class="back-to-top" aria-label="Ir arriba" title="Ir arriba">
        <i class="fas fa-chevron-up"></i>
    </button>

    <style>
    /* Back to top button styles */
    .back-to-top{position:fixed;right:20px;bottom:24px;z-index:12000;display:inline-flex;align-items:center;justify-content:center;width:52px;height:52px;border-radius:14px;background:linear-gradient(135deg,#0ea5a4,#06b6d4);color:#fff;border:0;box-shadow:0 8px 24px rgba(2,6,23,0.35);cursor:pointer;transition:transform .12s ease,opacity .18s ease,visibility .18s;opacity:0;visibility:hidden}
    .back-to-top:focus{outline:3px solid rgba(6,182,212,0.25)}
    .back-to-top svg{display:block;color:#fff}
    /* Ensure the inner path uses a visible fill color even if currentColor isn't inherited */
    .back-to-top svg path{fill:#ffffff}
    .back-to-top.show{opacity:1;visibility:visible;transform:translateY(0)}
    .back-to-top:active{transform:scale(.96)}
    @media (max-width:640px){.back-to-top{right:14px;bottom:18px;width:48px;height:48px;border-radius:12px}}
    </style>

    <script>
    (function($){
        $(function(){
            var $modal = $('#image-modal');
            var $panel = $modal.find('.im-panel');
            $(document).on('click', '.thumb img', function(e){
                e.preventDefault();
                var $img = $(this);
                var src = $img.attr('data-large') || $img.attr('src');
                var alt = $img.attr('alt') || '';
                $modal.find('.im-img').attr('src', src).attr('alt', alt);
                $modal.find('.im-caption').text(alt || '');
                $modal.addClass('open').attr('aria-hidden','false');
                $('body').addClass('im-lock').css('overflow','hidden');
            });
            function closeModal(){
                $modal.removeClass('open').attr('aria-hidden','true');
                setTimeout(function(){ $modal.find('.im-img').attr('src',''); $('body').removeClass('im-lock').css('overflow',''); }, 220);
            }
            $modal.on('click', '.im-backdrop, .im-close', function(){ closeModal(); });
            $panel.on('click', function(e){ e.stopPropagation(); });
            $(document).on('keydown', function(e){ if(e.key === 'Escape' || e.keyCode === 27){ if($modal.hasClass('open')) closeModal(); } });
            $modal.find('.im-img').on('error', function(){ $(this).attr('alt','Error al cargar la imagen'); });
        });
    })(jQuery);
    </script>

    <script>
    (function($){
        $(function(){
            var $btn = $('#btn-back-to-top');

            // Mostrar/ocultar al hacer scroll
            function toggleBtn(){
                if($(window).scrollTop() > 300){
                    $btn.addClass('show');
                } else {
                    $btn.removeClass('show');
                }
            }

            $(window).on('scroll resize', toggleBtn);
            toggleBtn();

            // scroll suave al hacer click
            $btn.on('click', function(e){
                e.preventDefault();
                $('html, body').animate({scrollTop: 0}, 500);
            });

            // accesibilidad: tecla 'Home' también lleva arriba
            $(document).on('keydown', function(e){ if(e.key === 'Home'){ $('html, body').animate({scrollTop:0}, 500); } });
        });
    })(jQuery);
    </script>