# Changelog

## 1.0.0-beta.7 – 2026-12-28

- Kern klxm/videojs_base 1.0.0-beta.13: Auf iPhone und iPad starten Videos mit Untertiteln, Kapiteln oder Vorschaubildern wieder. Safari auf iOS lud die Datei, spielte sie aber nicht ab, solange `<track>`-Elemente im Video standen. Die Spuren kommen jetzt erst beim Start dazu, die Untertitel-Auswahl erscheint dann wie gewohnt.
- Kern 1.0.0-beta.12 enthalten: optionaler Port für Standbilder von YouTube und Vimeo (`Ports::registerStills()`), in dieser Hülle nicht belegt.

## 1.0.0-beta.6 – 2026-12-03

- Kern klxm/videojs_base 1.0.0-beta.11.
- Gestaltung: neues Feld **Bildausschnitt** – *Füllen* (Standard, ohne Balken) oder *Ganz zeigen* (ggf. mit Balken).

## 1.0.0-beta.5 – 2026-12-03

- Kern klxm/videojs_base 1.0.0-beta.10: Der Audio-Player ist standardmäßig ebenfalls eckig und folgt der Einstellung „Ecken“.
- README: neue Screenshots (eckig, ohne Balken, mediaplace).

## 1.0.0-beta.4 – 2026-12-03

- Kern klxm/videojs_base 1.0.0-beta.9: auch mit strenger Content-Security-Policy (`style-src 'self'`) keine Meldungen mehr – der Player erzeugt keine Inline-Styles.

## 1.0.0-beta.3 – 2026-12-03

- **mediaplace** (ab 3.6): Videos erscheinen im Detail-Panel im Player (Extension Point `MEDIAPLACE_DETAIL_PLAYER`). Audio bleibt dort beim Player des Browsers, weil das Panel zu schmal ist.
- Backend: Das Player-Modul lädt von selbst nach, wenn ein Player per Ajax erscheint; die Gestaltung gilt auch im Backend.
- `REX_VIDEOJS`: neue Argumente `chapters`, `skin` und `class`.
- README: vollständige Anleitung für Module (REX_VIDEOJS), PHP, HTML/Editoren, CSS-Variablen und häufige Fragen.

## 1.0.0-beta.2 – 2026-12-03

- Kern klxm/videojs_base 1.0.0-beta.8.
- Standard eckig und ohne Balken: Standbild und Video füllen den Player; das Seitenverhältnis kommt aus den Maßen im Medienpool.
- Nur Videos mit Bedienelementen (`controls`) werden zum Player – Hintergrund- und Deko-Videos bleiben unverändert. Ausnahme je Element: `data-videojs="off"`.

## 1.0.0-beta.1 – 2026-12-03

- Erste Fassung: Video.js 10 für REDAXO 5 auf dem gemeinsamen Kern [klxm/videojs_base](https://github.com/KLXM/videojs_base) 1.0.0-beta.6.
- Player für Dateien aus dem Medienpool (gleichnamige Fassungen, Standbild und Untertitel werden automatisch übernommen), Audio, HLS, YouTube und Vimeo.
- `REX_VIDEOJS[…]` für Module und Templates, `VideoJs::player()` für eigenen Code.
- Editor-Inhalte: `<oembed>` (TinyMCE, CKEditor 5) und `<video>` werden zu Playern.
- consent_kit: YouTube/Vimeo im 2-Klick-Platzhalter, Standbild über den eigenen Server.
- Medienpool: Vorschau des Players in der Detailansicht, Metainfo-Feld „Vorschaubild (Video)“.
- **Gestaltung** (Theme Builder): Aussehen Milchglas/Neutral, Akzentfarbe, Schrift auf Akzent, Rahmen, Fokusrahmen, Ecken, Größe der Bedienelemente, Schrift – mit Live-Vorschau (hell/dunkel). Ausgabe als Datei mit Prüfsumme im Namen (keine Inline-Styles, CSP). Eine früher gesetzte Akzentfarbe wird übernommen.
- Einstellungen: Umwandlung von Editor-Videos und iframes, Einwilligung.
- README mit Screenshots (Branch `assets`).
