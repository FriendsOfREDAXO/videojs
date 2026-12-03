<?php

namespace FriendsOfRedaxo\VideoJs\Rex;

use Klxm\VideojsBase\Port\Texts;
use rex;
use rex_clang;
use rex_i18n;

/** Sprache: im Frontend die der aktuellen Sprache (Code „de“, „de_de“ → „de“), im Backend die des Benutzers */
final class RexTexts implements Texts
{
    public function language(): string
    {
        $code = rex::isBackend() ? rex_i18n::getLanguage() : (rex_clang::getCurrent()?->getCode() ?? 'de');
        $code = strtolower(str_replace('_', '-', (string) $code));

        return 1 === preg_match('~^([a-z]{2,3})~', $code, $m) ? $m[1] : 'de';
    }
}
