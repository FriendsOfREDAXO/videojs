# Changelog

## 1.0.0-beta.1 – 2026-12-03

- Erste Fassung: Video.js 10 für REDAXO 5 auf dem gemeinsamen Kern [klxm/videojs_base](https://github.com/KLXM/videojs_base) 1.0.0-beta.4.
- Player für Dateien aus dem Medienpool (gleichnamige Fassungen, Standbild und Untertitel werden automatisch übernommen), Audio, HLS, YouTube und Vimeo.
- `REX_VIDEOJS[…]` für Module und Templates, `VideoJs::player()` für eigenen Code.
- Editor-Inhalte: `<oembed>` (TinyMCE, CKEditor 5) und `<video>` werden zu Playern.
- consent_kit: YouTube/Vimeo im 2-Klick-Platzhalter, Standbild über den eigenen Server.
- Medienpool: Vorschau des Players in der Detailansicht, Metainfo-Feld „Vorschaubild (Video)“.
- Einstellungen: Umwandlung von Editor-Videos und iframes, Einwilligung, Akzentfarbe.
- README mit Screenshots (Branch `assets`).
