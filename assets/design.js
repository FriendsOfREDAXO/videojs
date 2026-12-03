// Design-Seite: Farbwähler ↔ Textfeld, Live-Vorschau (Variablen am Vorschau-Container), Skin, Hintergrund, CSS-Ausgabe
(function () {
    function init() {
        var form = document.querySelector('.videojs-design-form');
        var preview = document.querySelector('[data-videojs-preview]');
        if (!form || !preview) return;
        var output = document.querySelector('[data-videojs-css]');
        var inputs = form.querySelectorAll('[data-videojs-var]');
        var valid = {
            color: /^(#[0-9a-f]{3}|#[0-9a-f]{6}|#[0-9a-f]{8}|(rgb|rgba|hsl|hsla|oklch)\([\d\s.,%\/+-]{1,60}\))$/i,
            length: /^\d{1,3}(\.\d{1,3})?(px|rem|em|%)$/,
            font: /^[\w\s,"'.-]{1,200}$/,
            keyword: /^[a-z-]{1,40}$/
        };
        function apply() {
            var rules = [];
            inputs.forEach(function (input) {
                var value = input.value.trim();
                var ok = value === '' || valid[input.dataset.type].test(value);
                input.closest('.form-group').classList.toggle('has-error', !ok);
                if (value !== '' && ok) {
                    preview.style.setProperty(input.dataset.videojsVar, value);
                    rules.push(input.dataset.videojsVar + ':' + value);
                } else {
                    preview.style.removeProperty(input.dataset.videojsVar);
                }
                var swatch = form.querySelector('.videojs-swatch[data-for="' + input.id + '"]');
                if (swatch && /^#[0-9a-f]{6}$/i.test(value)) swatch.value = value;
            });
            if (output) output.textContent = ':root{' + rules.join(';') + '}';
        }
        form.addEventListener('input', function (event) {
            var t = event.target;
            if (t.classList.contains('videojs-swatch')) {
                var field = document.getElementById(t.dataset.for);
                field.value = t.value;
            }
            if (t.matches('[data-videojs-skin]')) {
                preview.querySelectorAll('.videojs-preview-set').forEach(function (set) { set.hidden = set.dataset.skin !== t.value; });
            }
            apply();
        });
        document.querySelectorAll('.videojs-preview-bg [data-bg]').forEach(function (button) {
            button.addEventListener('click', function () {
                preview.dataset.bg = button.dataset.bg;
                document.querySelectorAll('.videojs-preview-bg [data-bg]').forEach(function (b) {
                    b.classList.toggle('active', b === button);
                    b.setAttribute('aria-pressed', b === button ? 'true' : 'false');
                });
            });
        });
        apply();
    }
    if (window.jQuery) { jQuery(document).on('rex:ready', init); } else { document.addEventListener('DOMContentLoaded', init); }
})();
