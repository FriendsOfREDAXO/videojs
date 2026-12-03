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
    public static function fromVar(string $src, string $title = '', string $poster = '', string $ratio = '', string $captions = '', string $lang = '', string $thumbnails = '', string $ambient = '', string $chapters = '', string $skin = '', string $class = ''): string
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
        if ('' !== $chapters) {
            $player->chapters($chapters, '' !== $lang ? $lang : (new Rex\RexTexts())->language());
        }
        if ('' !== $thumbnails) {
            $player->thumbnails($thumbnails);
        }
        if ('' !== $skin) {
            $player->skin($skin);
        }
        if ('' !== $class) {
            $player->addClass($class);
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
        return Head::inject($html, self::designUrl());
    }

    /**
     * Gestaltung als Datei (strenge CSP: keine Inline-Styles). Wird beim Speichern der Design-Seite geschrieben;
     * fehlt sie (Neuinstallation, gelöschte Assets), entsteht sie hier neu.
     */
    public static function designUrl(): string
    {
        $addon = rex_addon::get('videojs');
        $values = (array) $addon->getConfig('design', []);
        if ([] === $values) {
            return '';
        }
        $name = (string) $addon->getConfig('design_file', '');
        if ('' === $name || !is_file($addon->getAssetsPath('design/' . $name))) {
            $name = (string) self::writeDesign($values);
        }

        return '' === $name ? '' : Rex\RexAssets::absolute(\rex_url::addonAssets('videojs', 'design/' . $name));
    }

    /** Schreibt die Design-Datei und merkt sich ihren Namen */
    public static function writeDesign(array $values): ?string
    {
        $name = \Klxm\VideojsBase\Design::file(rex_addon::get('videojs')->getAssetsPath('design'), $values);
        rex_addon::get('videojs')->setConfig('design_file', (string) $name);

        return $name;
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

    /**
     * mediaplace: Player statt <video> des Browsers im Detail-Panel. Audio bleibt beim Browser – die Bedienleiste von
     * Video.js braucht mehr Breite, als das Panel hat.
     */
    public static function mediaplacePlayer(rex_extension_point $ep): string
    {
        $subject = (string) $ep->getSubject();
        $name = (string) $ep->getParam('filename');
        if ('' !== $subject || '' === $name || 'video' !== $ep->getParam('type')) {
            return $subject;
        }

        return Player::for($name)->html();
    }
}
