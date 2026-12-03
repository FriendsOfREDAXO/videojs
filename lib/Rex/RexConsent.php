<?php

namespace FriendsOfRedaxo\VideoJs\Rex;

use FriendsOfRedaxo\ConsentKit\Consent as ConsentKit;
use FriendsOfRedaxo\ConsentKit\Thumbnail;
use Klxm\VideojsBase\Port\Consent;
use rex_addon;

/** consent_kit: Player im 2-Klick-Platzhalter, Standbild von YouTube/Vimeo über den eigenen Server (consent_kit ≥ 1.9) */
final class RexConsent implements Consent
{
    public function wrap(string $service, string $html, array $options = []): string
    {
        return ConsentKit::embed($service, $html, $options);
    }

    public function poster(string $service, string $videoId): ?string
    {
        if (!class_exists(Thumbnail::class) || !(bool) rex_addon::get('consent_kit')->getConfig('video_poster', true)) {
            return null;
        }

        return Thumbnail::url($service, $videoId);
    }
}
