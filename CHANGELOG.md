# Changelog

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
