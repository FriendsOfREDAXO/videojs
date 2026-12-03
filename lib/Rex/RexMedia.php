<?php

namespace FriendsOfRedaxo\VideoJs\Rex;

use Klxm\VideojsBase\Port\Media;
use Klxm\VideojsBase\Source;
use rex_media;
use rex_url;

/**
 * Medienpool. Zu „film.mp4“ werden gleichnamige Dateien übernommen, wenn es sie gibt:
 *  - film.webm / film.mp4 (weitere Fassung), film.mobile.mp4 (für schmale Bildschirme)
 *  - film.jpg / film.webp / film.png (Standbild) – oder das Feld „Vorschaubild“ (med_poster) der Metainfos
 *  - film.de.vtt, film.en.vtt … (Untertitel), film.vtt (Untertitel in der Sprache der Seite)
 *  - film.chapters.de.vtt (Kapitel), film.thumbnails.vtt (Vorschaubilder auf der Zeitleiste)
 * Titel: Titel des Mediums im Medienpool.
 */
final class RexMedia implements Media
{
    private const POSTER = ['webp', 'jpg', 'jpeg', 'png', 'avif'];
    private const LANGUAGES = ['de' => 'Deutsch', 'en' => 'English', 'fr' => 'Français', 'es' => 'Español', 'it' => 'Italiano', 'nl' => 'Nederlands', 'tr' => 'Türkçe', 'uk' => 'Українська', 'ar' => 'العربية'];

    public function resolve(string $name): ?array
    {
        $media = rex_media::get($name);
        $detected = Source::detect($name);
        if (null === $media || null === $detected) {
            return null;
        }
        $base = pathinfo($name, PATHINFO_FILENAME);
        $extension = strtolower(pathinfo($name, PATHINFO_EXTENSION));

        $sources = [];
        $mobile = $base . '.mobile.' . $extension;
        if (null !== rex_media::get($mobile)) {
            $sources[] = ['url' => self::mediaUrl($mobile), 'type' => $detected['type'], 'media' => '(max-width: 640px)'];
        }
        if (Source::FILE === $detected['kind'] && 'webm' !== $extension && null !== rex_media::get($base . '.webm')) {
            $sources[] = ['url' => self::mediaUrl($base . '.webm'), 'type' => 'video/webm'];
        }
        $sources[] = ['url' => self::mediaUrl($name), 'type' => $detected['type']];

        $out = ['sources' => $sources, 'title' => trim((string) $media->getTitle())];
        $poster = trim((string) $media->getValue('med_poster'));
        if ('' === $poster || null === rex_media::get($poster)) {
            $poster = '';
            foreach (self::POSTER as $ext) {
                if (null !== rex_media::get($base . '.' . $ext)) {
                    $poster = $base . '.' . $ext;
                    break;
                }
            }
        }
        if ('' !== $poster) {
            $out['poster'] = self::mediaUrl($poster);
        }

        $tracks = [];
        foreach (self::LANGUAGES as $lang => $label) {
            if (null !== rex_media::get($base . '.' . $lang . '.vtt')) {
                $tracks[] = ['src' => self::mediaUrl($base . '.' . $lang . '.vtt'), 'kind' => 'subtitles', 'srclang' => $lang, 'label' => $label];
            }
            if (null !== rex_media::get($base . '.chapters.' . $lang . '.vtt')) {
                $tracks[] = ['src' => self::mediaUrl($base . '.chapters.' . $lang . '.vtt'), 'kind' => 'chapters', 'srclang' => $lang, 'label' => 'Kapitel'];
            }
        }
        if ([] === $tracks && null !== rex_media::get($base . '.vtt')) {
            $lang = (new RexTexts())->language();
            $tracks[] = ['src' => self::mediaUrl($base . '.vtt'), 'kind' => 'subtitles', 'srclang' => $lang, 'label' => self::LANGUAGES[$lang] ?? $lang];
        }
        if ([] !== $tracks) {
            $out['tracks'] = $tracks;
        }
        $width = (int) $media->getWidth();
        $height = (int) $media->getHeight();
        if ($width > 0 && $height > 0) {
            $out += ['width' => $width, 'height' => $height];
        }

        return $out;
    }

    public function url(string $name): ?string
    {
        return null !== rex_media::get($name) ? self::mediaUrl($name) : null;
    }

    private static function mediaUrl(string $name): string
    {
        $url = rex_url::media($name);
        return str_starts_with($url, './') ? '/' . substr($url, 2) : (str_starts_with($url, '../') ? '/' . ltrim(substr($url, 3), '/') : $url);
    }
}
