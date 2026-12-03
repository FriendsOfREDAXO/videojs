<?php

/**
 * REX_VIDEOJS[src="film.mp4" title="Trailer"] – Player in Templates und Modulen.
 *
 * Argumente: src (Pflicht: Medienpool-Name, Adresse, YouTube/Vimeo), title, poster, ratio (16/9, 4/3, 1/1, 9/16, 21/9),
 * captions (VTT), lang (Sprache der Untertitel, Standard: Seite), chapters (VTT), thumbnails (VTT), ambient (1 = stumme
 * Schleife), skin (default | neutral), class (zusätzliche CSS-Klassen).
 * Werte dürfen andere REX_-Variablen enthalten, z. B. REX_VIDEOJS[src="REX_MEDIA[1]" title="REX_VALUE[2]"].
 */
class rex_var_videojs extends rex_var
{
    protected function getOutput()
    {
        if (!$this->hasArg('src')) {
            return false;
        }
        // getParsedArg liefert PHP-Code (Zeichenkette oder Ausdruck), auch mit verschachtelten REX_-Variablen
        $src = $this->getParsedArg('src');
        $args = [];
        foreach (['title', 'poster', 'ratio', 'captions', 'lang', 'thumbnails', 'ambient', 'chapters', 'skin', 'class'] as $name) {
            $args[$name] = $this->hasArg($name) ? $this->getParsedArg($name) : "''";
        }

        return '\FriendsOfRedaxo\VideoJs\VideoJs::fromVar(' . $src . ', ' . implode(', ', $args) . ')';
    }
}
