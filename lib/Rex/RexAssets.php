<?php

namespace FriendsOfRedaxo\VideoJs\Rex;

use Klxm\VideojsBase\Port\Assets;
use rex_addon;
use rex_url;

/** Bundle of the core, published to assets/addons/videojs/dist/ – absolute paths, cache buster from the addon version */
final class RexAssets implements Assets
{
    public function url(string $file): string
    {
        $addon = rex_addon::get('videojs');
        $path = $addon->getAssetsPath('dist/' . $file);
        $version = $addon->getVersion() . (is_file($path) ? '-' . filemtime($path) : '');
        return self::absolute(rex_url::addonAssets('videojs', 'dist/' . $file)) . '?v=' . rawurlencode($version);
    }

    /** rex_url liefert im Frontend relative Pfade (./assets/…, im Backend ../assets/…) – für Unterseiten absolut machen */
    public static function absolute(string $url): string
    {
        if (str_starts_with($url, './')) {
            return '/' . substr($url, 2);
        }
        if (str_starts_with($url, '../')) {
            return '/' . ltrim(substr($url, 3), '/');
        }

        return $url;
    }
}
