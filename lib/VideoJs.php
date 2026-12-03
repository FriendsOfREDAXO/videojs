<?php

namespace FriendsOfRedaxo\VideoJs;

use Klxm\VideojsBase\Embed;
use Klxm\VideojsBase\Head;
use Klxm\VideojsBase\Player;
use Klxm\VideojsBase\Source;
use rex_addon;
use rex_extension_point;
use rex_media;

/** REDAXO-5-Seite des Players: Ausgabefilter, Medienpool-Vorschau, Abkürzung für Module */
final class VideoJs
{
    /** Kurzform für Module und Templates: VideoJs::player('film.mp4', 'Titel') */
    public static function player(string $source, string $title = ''): Player
    {
        return Player::for($source)->title($title);
    }

    /** Für REX_VIDEOJS[…] */
    public static function fromVar(string $src, string $title = '', string $poster = '', string $ratio = '', string $captions = '', string $lang = '', string $thumbnails = '', string $ambient = ''): string
    {
        $player = Player::for($src)->title($title);
        if ('' !== $poster) {
            $player->poster($poster);
        }
        if ('' !== $ratio) {
            $player->ratio($ratio);
        }
        if ('' !== $captions) {
            $code = '' !== $lang ? $lang : (new Rex\RexTexts())->language();
            $player->captions($captions, $code, strtoupper($code), true);
        }
        if ('' !== $thumbnails) {
            $player->thumbnails($thumbnails);
        }
        if ('' !== $ambient && '0' !== $ambient) {
            $player->ambient();
        }

        return $player->html();
    }

    /** Ausgabefilter im Frontend */
    public static function filter(string $html): string
    {
        $addon = rex_addon::get('videojs');
        if (false !== stripos($html, '<oembed') || false !== stripos($html, '<video') || false !== stripos($html, '<iframe')) {
            $html = Embed::rewrite($html, ['video' => (bool) $addon->getConfig('rewrite_video', true), 'iframes' => (bool) $addon->getConfig('rewrite_iframes', false)]);
        }
        $html = Head::inject($html);
        $accent = trim((string) $addon->getConfig('accent', ''));
        if (1 === preg_match('~^#[0-9a-f]{6}$~i', $accent) && str_contains($html, 'data-videojs-base') && false !== ($pos = stripos($html, '</head>'))) {
            // Akzentfarbe aus den Einstellungen – als Stylesheet-Regel, kein style-Attribut
            $html = substr($html, 0, $pos) . '<style data-videojs-accent>:root{--videojs-accent:' . $accent . '}</style>' . substr($html, $pos);
        }

        return $html;
    }

    /** Vorschau des Players in der Detailansicht des Medienpools */
    public static function mediaSidebar(rex_extension_point $ep): ?string
    {
        // Parameter „media“ ist dort ein rex_sql – der Dateiname reicht
        $name = (string) $ep->getParam('filename');
        if ('' === $name || null === rex_media::get($name) || null === Source::detect($name)) {
            return $ep->getSubject();
        }
        $player = Player::for($name)->html();
        if ('' === $player) {
            return $ep->getSubject();
        }

        return $ep->getSubject() . '<div class="videojs-preview" data-videojs-preview>' . $player . '</div>';
    }
}
