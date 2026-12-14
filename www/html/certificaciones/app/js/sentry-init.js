(function () {
    function tryInit() {
        var dsn = window.SENTRY_DSN || '';
        if (!dsn) { return; }
        if (!window.Sentry) { console.warn('Sentry SDK no cargado'); return; }
        if (window.__SENTRY_ANG_INIT__) return;
        window.__SENTRY_ANG_INIT__ = true;
        try {
            window.Sentry.init({
                dsn: dsn,
                environment: window.SENTRY_ENV || 'legacy-angular-prod',
                tracesSampleRate: Number(window.SENTRY_TRACES_SAMPLE_RATE || 0.0)
            });
            window.testSentryNgError = function () { throw new Error('AngularJS Sentry test error'); };
            window.testSentryNgMessage = function () { Sentry.captureMessage('AngularJS Sentry test message'); };
        } catch (e) { console.warn('Error inicializando Sentry AngularJS', e); }
    }

    // Intento inmediato (por si el config ya llegó)
    tryInit();
    // Y suscríbete al evento de config para inicializar cuando esté listo
    try { window.addEventListener('sentry:config', tryInit); } catch(e) { /* ignore */ }
})();
