<?php

use Klxm\VideojsBase\Design;
use Klxm\VideojsBase\Player;

$addon = rex_addon::get('videojs');
$csrf = rex_csrf_token::factory('videojs_design');
$message = '';

if ('post' === rex_request::requestMethod()) {
    if (!$csrf->isValid()) {
        $message = rex_view::error(rex_i18n::msg('csrf_token_invalid'));
    } elseif (rex_request::post('reset', 'bool', false)) {
        $addon->setConfig('design', []);
        $addon->setConfig('skin', 'default');
        FriendsOfRedaxo\VideoJs\VideoJs::writeDesign([]);
        $message = rex_view::success(rex_i18n::msg('videojs_design_reset_done'));
    } else {
        $posted = rex_request::post('vars', 'array', []);
        $clean = Design::clean($posted);
        $addon->setConfig('design', $clean);
        FriendsOfRedaxo\VideoJs\VideoJs::writeDesign($clean);
        $addon->setConfig('skin', Design::skin(rex_request::post('skin', 'string', 'default')));
        $rejected = array_diff(array_keys(array_filter($posted, static fn ($v): bool => '' !== trim((string) $v))), array_keys($clean));
        $message = [] === $rejected
            ? rex_view::success(rex_i18n::msg('videojs_design_saved'))
            : rex_view::warning(rex_i18n::msg('videojs_design_invalid', implode(', ', array_map(static fn ($n) => rex_i18n::msg('videojs_var_' . str_replace('-', '_', $n)), $rejected))));
    }
}

$values = (array) $addon->getConfig('design', []);
$skin = Design::skin((string) $addon->getConfig('skin', 'default'));

// Felder
$fields = '';
foreach (Design::VARIABLES as $name => [$type, $default]) {
    $id = 'videojs-var-' . $name;
    $value = (string) ($values[$name] ?? '');
    $label = rex_i18n::msg('videojs_var_' . str_replace('-', '_', $name));
    $help = rex_i18n::msg('videojs_var_' . str_replace('-', '_', $name) . '_help');
    $placeholder = '' !== $default ? $default : rex_i18n::msg('videojs_design_default');
    $input = '<input type="text" class="form-control" id="' . $id . '" name="vars[' . $name . ']" value="' . rex_escape($value) . '" placeholder="' . rex_escape($placeholder) . '" data-videojs-var="--videojs-' . $name . '" data-type="' . $type . '" spellcheck="false" autocomplete="off">';
    if ('keyword' === $type) {
        // Auswahl statt Freitext: leer = Standard der Hülle (z. B. cover)
        $options = '<option value="">' . rex_escape(rex_i18n::msg('videojs_design_default') . ' (' . $default . ')') . '</option>';
        foreach (Design::KEYWORDS[$name] ?? [] as $word) {
            $options .= '<option value="' . rex_escape($word) . '"' . ($word === $value ? ' selected' : '') . '>' . rex_i18n::msg('videojs_var_' . str_replace('-', '_', $name) . '_' . $word) . '</option>';
        }
        $input = '<select class="form-control" id="' . $id . '" name="vars[' . $name . ']" data-videojs-var="--videojs-' . $name . '" data-type="keyword">' . $options . '</select>';
    }
    if ('color' === $type) {
        $input = '<div class="input-group"><span class="input-group-addon videojs-swatch-wrap"><input type="color" class="videojs-swatch" value="' . rex_escape(1 === preg_match('~^#[0-9a-f]{6}$~i', $value) ? $value : '#ffffff') . '" aria-label="' . $label . '" tabindex="-1" data-for="' . $id . '"></span>' . $input . '</div>';
    }
    // rex_i18n::msg() maskiert bereits – nicht noch einmal
    $fields .= '<div class="form-group"><label for="' . $id . '">' . $label . '</label>' . $input . '<p class="help-block">' . $help . '</p></div>';
}

$skins = '<fieldset class="videojs-skins"><legend>' . rex_i18n::msg('videojs_design_skin') . '</legend>';
foreach (Design::SKINS as $s) {
    $skins .= '<label class="videojs-skin-choice"><input type="radio" name="skin" value="' . $s . '"' . ($s === $skin ? ' checked' : '') . ' data-videojs-skin> <strong>' . rex_i18n::msg('videojs_skin_' . $s) . '</strong> <span class="help-block">' . rex_i18n::msg('videojs_skin_' . $s . '_help') . '</span></label>';
}
$skins .= '</fieldset>';

$form = '<form method="post" action="' . rex_url::currentBackendPage() . '" class="videojs-design-form">' . $csrf->getHiddenField()
    . $skins . $fields
    . '<footer class="videojs-design-footer"><button type="submit" class="btn btn-save">' . rex_i18n::msg('videojs_design_save') . '</button> '
    . '<button type="submit" class="btn btn-default" name="reset" value="1" data-confirm="' . rex_i18n::msg('videojs_design_reset_confirm') . '">' . rex_i18n::msg('videojs_design_reset') . '</button></footer></form>';

// Vorschau: erstes Video und erstes Audio aus dem Medienpool, je Skin
$pick = static function (string $pattern): ?string {
    $row = rex_sql::factory()->getArray('SELECT filename FROM ' . rex::getTable('media') . ' WHERE filetype LIKE ? ORDER BY updatedate DESC LIMIT 1', [$pattern]);
    return $row[0]['filename'] ?? null;
};
$video = $pick('video/%');
$audio = $pick('audio/%');
$preview = '';
foreach (Design::SKINS as $s) {
    $set = '';
    if (null !== $video) {
        $set .= Player::for($video)->skin($s)->html();
    }
    if (null !== $audio) {
        $set .= '<div class="videojs-preview-audio">' . Player::for($audio)->skin($s)->html() . '</div>';
    }
    $preview .= '<div class="videojs-preview-set" data-skin="' . $s . '"' . ($s === $skin ? '' : ' hidden') . '>' . $set . '</div>';
}
if (null === $video && null === $audio) {
    $preview = '<p class="text-muted">' . rex_i18n::msg('videojs_design_no_media') . '</p>';
}
$toolbar = '<div class="btn-group videojs-preview-bg" role="group" aria-label="' . rex_i18n::msg('videojs_design_background') . '">'
    . '<button type="button" class="btn btn-default btn-xs active" data-bg="light" aria-pressed="true">' . rex_i18n::msg('videojs_design_bg_light') . '</button>'
    . '<button type="button" class="btn btn-default btn-xs" data-bg="dark" aria-pressed="false">' . rex_i18n::msg('videojs_design_bg_dark') . '</button></div>';

$css = Design::css($values);
$file = (string) $addon->getConfig('design_file', '');
$export = '<details class="videojs-css-export"><summary>' . rex_i18n::msg('videojs_design_css') . '</summary><p class="help-block">' . rex_i18n::msg('videojs_design_css_help') . ('' !== $file ? ' <code>' . rex_escape(FriendsOfRedaxo\VideoJs\Rex\RexAssets::absolute(rex_url::addonAssets('videojs', 'design/' . $file))) . '</code>' : '') . '</p><pre><code data-videojs-css>' . rex_escape('' !== $css ? $css : ':root{}') . '</code></pre></details>';

echo $message;
$fragment = new rex_fragment();
$fragment->setVar('title', rex_i18n::msg('videojs_design'), false);
$fragment->setVar('body', '<div class="videojs-design"><div class="videojs-design-controls">' . $form . $export . '</div>'
    . '<div class="videojs-design-preview-wrap"><div class="videojs-design-preview-head"><strong>' . rex_i18n::msg('videojs_design_preview') . '</strong>' . $toolbar . '</div>'
    . '<div class="videojs-design-preview" data-videojs-preview data-bg="light">' . $preview . '</div></div></div>', false);
echo $fragment->parse('core/page/section.php');
