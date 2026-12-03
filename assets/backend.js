// Medienpool-Vorschau: das Modul des Players nachladen, wenn die Seite einen Player enthält
(function () {
    function load() {
        if (window.rex && rex.videojs_module && document.querySelector('video-player, audio-player')) {
            import(rex.videojs_module);
        }
    }
    if (window.jQuery) {
        jQuery(document).on('rex:ready', load);
    } else {
        document.addEventListener('DOMContentLoaded', load);
    }
})();
