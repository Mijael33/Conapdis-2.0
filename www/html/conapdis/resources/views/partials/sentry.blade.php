@php($__sentryDsn = config('sentry.dsn') ?: env('SENTRY_LARAVEL_DSN') ?: env('SENTRY_DSN'))
<script>
// Helpers siempre disponibles aunque no se cargue Sentry
// triggerFrontendError: genera una excepción real (aparecerá roja en consola) para validar captura
window.triggerFrontendError = window.triggerFrontendError || function(){ throw new Error('Frontend Sentry test error'); };
// triggerUnhandledRejection: genera un rejection no manejado
window.triggerUnhandledRejection = window.triggerUnhandledRejection || function(){ Promise.reject(new Error('Frontend unhandled rejection test')); };
// triggerConsoleMessage: envía un mensaje (si Sentry cargó) sin romper la UI
window.triggerConsoleMessage = window.triggerConsoleMessage || function(){ if (window.Sentry) Sentry.captureMessage('Mensaje manual de prueba Sentry JS'); else console.warn('Sentry no cargado aún'); };
// testSentryException / testSentryMessage: pruebas silenciosas que NO lanzan error en la consola
window.testSentryException = window.testSentryException || function(){ if (window.Sentry) Sentry.captureException(new Error('Sentry silent exception test')); else console.warn('Sentry no disponible'); };
window.testSentryMessage = window.testSentryMessage || function(){ if (window.Sentry) Sentry.captureMessage('Sentry silent message test'); else console.warn('Sentry no disponible'); };
</script>
@if($__sentryDsn)
    <!-- Sentry Browser SDK -->
    <script src="https://browser.sentry-cdn.com/7.114.0/bundle.tracing.replay.min.js" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script>
        (function(){
            if (!window.Sentry || window.__SENTRY_INIT_DONE__) return;
            window.__SENTRY_INIT_DONE__ = true;
            try {
                Sentry.init({
                    dsn: "{{ $__sentryDsn }}",
                    environment: "{{ app()->environment() }}",
                    tracesSampleRate: 0.0,
                    replaysSessionSampleRate: 0.0,
                    replaysOnErrorSampleRate: 1.0,
                    beforeSend(event, hint) {
                        // Ignorar objetos jQuery que no son excepciones reales
                        if (hint && hint.originalException) {
                            const exception = hint.originalException;
                            // Verificar si es un objeto jQuery (tiene propiedades como isTrigger, jQuery, etc.)
                            if (typeof exception === 'object' && exception !== null) {
                                if (exception.isTrigger !== undefined || 
                                    (typeof exception.jquery !== 'undefined' && exception.jquery !== null) ||
                                    (exception.constructor && exception.constructor.name && exception.constructor.name.startsWith('jQuery'))) {
                                    return null; // Ignorar este evento
                                }
                            }
                            // Verificar si el mensaje contiene identificadores jQuery
                            if (exception.message && typeof exception.message === 'string') {
                                if (exception.message.match(/jQuery\d+/)) {
                                    return null; // Ignorar este evento
                                }
                            }
                        }
                        // Verificar si el evento tiene datos que indican que es un objeto jQuery
                        if (event && event.exception && event.exception.values) {
                            for (let value of event.exception.values) {
                                if (value.type === 'Object') {
                                    // Verificar si el valor contiene propiedades jQuery
                                    const valueStr = String(value.value || '');
                                    if (valueStr.includes('isTrigger') || valueStr.includes('jQuery')) {
                                        return null; // Ignorar este evento
                                    }
                                }
                            }
                        }
                        return event;
                    },
                    ignoreErrors: [
                        // Ignorar errores comunes de jQuery que no son excepciones reales
                        'jQuery',
                        'isTrigger',
                        /jQuery\d+/,
                        // Ignorar errores de scripts de terceros
                        'Script error',
                        'ResizeObserver loop limit exceeded',
                        'Non-Error promise rejection captured',
                    ],
                });
                @auth
                Sentry.setUser({ id: {{ Auth::id() }}, email: "{{ Auth::user()->email }}", username: "{{ addslashes(Auth::user()->name) }}" });
                @endauth
            } catch(e) { console.warn('Fallo inicializando Sentry JS', e); }
        })();
    </script>
@endif
