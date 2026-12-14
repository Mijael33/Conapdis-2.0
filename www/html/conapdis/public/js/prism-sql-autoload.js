// Carga Prism.js y el lenguaje SQL si no está presente
(function() {
    function loadScript(url, callback) {
        var script = document.createElement('script');
        script.type = 'text/javascript';
        script.src = url;
        script.onload = callback;
        document.head.appendChild(script);
    }
    function loadCss(url) {
        var link = document.createElement('link');
        link.rel = 'stylesheet';
        link.href = url;
        document.head.appendChild(link);
    }
    if (!window.Prism) {
        loadCss('/plugins/custom/prismjs/prismjs.bundle.css');
        loadScript('/plugins/custom/prismjs/prismjs.bundle.js', function() {
            if (window.Prism && Prism.highlightAll) {
                Prism.highlightAll();
            }
        });
    } else {
        Prism.highlightAll();
    }
})();
