// Backend: das Modul des Players erst laden, wenn ein Player auf der Seite steht – auch wenn er später per Ajax
// kommt (Medienpool-Detail, mediaplace-Overlay, Vorschau anderer AddOns)
(function () {
    var loaded = false;
    function check() {
        if (loaded || !window.rex || !rex.videojs_module || !document.querySelector('video-player, audio-player')) {
            return;
        }
        loaded = true;
        import(rex.videojs_module);
        if (observer) {
            observer.disconnect();
        }
    }
    var observer = window.MutationObserver ? new MutationObserver(check) : null;
    function start() {
        check();
        if (!loaded && observer && document.body) {
            observer.observe(document.body, { childList: true, subtree: true });
        }
    }
    if (window.jQuery) {
        jQuery(document).on('rex:ready', start);
    } else {
        document.addEventListener('DOMContentLoaded', start);
    }
})();
