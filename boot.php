<?php

use FriendsOfRedaxo\VideoJs\Rex\RexAssets;
use FriendsOfRedaxo\VideoJs\Rex\RexConsent;
use FriendsOfRedaxo\VideoJs\Rex\RexMedia;
use FriendsOfRedaxo\VideoJs\Rex\RexTexts;
use FriendsOfRedaxo\VideoJs\VideoJs;
use Klxm\VideojsBase\Ports;

$addon = rex_addon::get('videojs');

$texts = new RexTexts();
Ports::register(new RexAssets(), new RexMedia(), $texts);
Klxm\VideojsBase\Player::defaults(['skin' => (string) $addon->getConfig('skin', 'default')]);
// consent_kit: YouTube/Vimeo im Platzhalter; erst nach PACKAGES_INCLUDED, damit consent_kit sicher geladen ist
rex_extension::register('PACKAGES_INCLUDED', static function () use ($addon): void {
    $useConsent = (bool) $addon->getConfig('consent', true) && rex_addon::get('consent_kit')->isAvailable();
    Ports::registerConsent($useConsent ? new RexConsent() : null);
});

if (rex::isFrontend()) {
    // vor consent_kit (LATE): Editor-Inhalte → Player, dann CSS/Modul nur auf Seiten mit Player
    rex_extension::register('OUTPUT_FILTER', static fn (rex_extension_point $ep): string => VideoJs::filter((string) $ep->getSubject()));
}

if (rex::isBackend() && rex::getUser()) {
    // Player im Backend: Medienpool-Detail, Hilfe, Gestaltung – und Vorschauen anderer AddOns (z. B. mediaplace), die
    // per Ajax auf jeder Seite erscheinen können. Klein: Stylesheet + Lader; das Modul kommt erst mit dem ersten Player.
    rex_view::addCssFile((new RexAssets())->url('videojs.css'));
    rex_view::setJsProperty('videojs_module', (new RexAssets())->url('videojs.js'));
    rex_view::addCssFile($addon->getAssetsUrl('backend.css') . '?v=' . $addon->getVersion());
    rex_view::addJsFile($addon->getAssetsUrl('backend.js') . '?v=' . $addon->getVersion());
    $design = VideoJs::designUrl();
    if ('' !== $design) {
        rex_view::addCssFile($design);
    }
    if ('videojs' === rex_be_controller::getCurrentPagePart(1) && 'design' === rex_be_controller::getCurrentPagePart(2)) {
        rex_view::addJsFile($addon->getAssetsUrl('design.js') . '?v=' . $addon->getVersion());
    }
    rex_extension::register('MEDIA_DETAIL_SIDEBAR', VideoJs::mediaSidebar(...));
    // mediaplace (ab 3.6): Player in der Vorschau des Detail-Panels
    rex_extension::register('MEDIAPLACE_DETAIL_PLAYER', VideoJs::mediaplacePlayer(...));
}
