# Video.js für REDAXO

Der Videoplayer [Video.js 10](https://videojs.org) für REDAXO 5: Videos und Audios aus dem Medienpool, HLS-Streams,
YouTube und Vimeo – barrierefrei, mit deutscher Oberfläche und datenschutzfreundlich. Arbeitet mit
[consent_kit](https://github.com/FriendsOfREDAXO/consent_kit) zusammen und macht aus Videos in TinyMCE und CKEditor 5
automatisch Player.

![Video-Player mit Standbild aus dem Medienpool](https://raw.githubusercontent.com/FriendsOfREDAXO/videojs/assets/player-poster.jpg)

Der Player-Teil ist der gemeinsame Kern [klxm/videojs_base](https://github.com/KLXM/videojs_base), den auch die
Fassung für REDAXO 6 und KLXM Studio nutzen.

## Was es kann

- **Medienpool:** Zu `film.mp4` werden gleichnamige Dateien automatisch übernommen – siehe unten.
- **Audio** (MP3, M4A, OGG …) mit eigenem, schmalen Player
- **HLS** (`.m3u8`) für Streams
- **YouTube und Vimeo:** Vor dem Abspielen geht nichts an den Anbieter. Mit consent_kit erscheint der Player erst nach
  Einwilligung im Platzhalter, der das Standbild des Videos über den eigenen Server zeigt. YouTube läuft über
  `youtube-nocookie.com`.
- **Untertitel, Kapitel, Vorschaubilder** auf der Zeitleiste
- **Editor-Inhalte:** Videos aus TinyMCE (Plugin for_oembed, Medien-Dialog) und CKEditor 5 werden zu Playern
- Oberfläche in der Sprache der Seite, Tastaturbedienung, Fokusrahmen, keine Inline-Stile (CSP)

![Wiedergabe mit Untertiteln und Bedienleiste](https://raw.githubusercontent.com/FriendsOfREDAXO/videojs/assets/player-untertitel.jpg)

![Audio-Player](https://raw.githubusercontent.com/FriendsOfREDAXO/videojs/assets/player-audio.png)

## In Modulen und Templates

```
REX_VIDEOJS[src="film.mp4"]
REX_VIDEOJS[src="REX_MEDIA[1]" title="REX_VALUE[1]"]
REX_VIDEOJS[src="https://www.youtube.com/watch?v=…" title="Interview"]
REX_VIDEOJS[src="podcast.mp3" title="Folge 12"]
REX_VIDEOJS[src="loop.mp4" ambient="1"]
```

| Argument | Bedeutung |
|---|---|
| `src` | Medienpool-Name, Adresse, YouTube- oder Vimeo-Link (Pflicht) |
| `title` | Titel – wichtig für Screenreader (Standard: Titel im Medienpool) |
| `poster` | Standbild (Medienpool-Name oder Adresse) |
| `ratio` | Seitenverhältnis: `16/9` (Standard), `4/3`, `1/1`, `9/16`, `21/9`, `3/2` |
| `captions`, `lang` | Untertitel-Datei (VTT) und ihre Sprache |
| `thumbnails` | Vorschaubilder für die Zeitleiste (VTT) |
| `ambient` | `1`: stumme Schleife ohne Bedienung im Vordergrund (Hintergrundvideo) |

Im eigenen PHP-Code:

```php
use FriendsOfRedaxo\VideoJs\VideoJs;

echo VideoJs::player('film.mp4', 'Trailer')
    ->captions('film.de.vtt', 'de', 'Deutsch', true)
    ->chapters('film.chapters.de.vtt', 'de')
    ->ratio('16/9')
    ->html();
```

Alle Methoden: siehe [klxm/videojs_base](https://github.com/KLXM/videojs_base#verwendung).

## Dateien im Medienpool

Zu einem Video `film.mp4` sucht der Player gleichnamige Dateien und nimmt sie mit:

| Datei | wird zu |
|---|---|
| `film.webm` | zweite Fassung (der Browser wählt) |
| `film.mobile.mp4` | Fassung für schmale Bildschirme (bis 640 px) |
| `film.jpg`, `film.webp`, `film.png` | Standbild – oder das Metainfo-Feld **Vorschaubild (Video)** |
| `film.de.vtt`, `film.en.vtt` … | Untertitel je Sprache |
| `film.vtt` | Untertitel in der Sprache der Seite |
| `film.chapters.de.vtt` | Kapitel |

Den Titel nimmt der Player aus dem Titel des Mediums. In der Detailansicht des Medienpools erscheint eine Vorschau:

![Medienpool: Vorschau des Players und Feld „Vorschaubild (Video)“](https://raw.githubusercontent.com/FriendsOfREDAXO/videojs/assets/backend-medienpool.png)

## Editoren

- **TinyMCE** (mit dem Plugin for_oembed): eingefügte YouTube-/Vimeo-Adressen werden als `<oembed>` gespeichert und
  im Frontend zum Player. Videos aus dem Medien-Dialog (`<video>`) ebenfalls, samt Untertiteln und Standbild.
- **CKEditor 5:** gleiches Speicherformat (`<figure class="media"><oembed>`).
- Eingefügte **iframes** von YouTube/Vimeo bleiben standardmäßig, wie sie sind (consent_kit sperrt sie); in den
  Einstellungen lassen sie sich ebenfalls in Player umwandeln.
- Zum Player wird nur ein `<video>` mit Bedienelementen (`controls`); Hintergrundvideos (`autoplay muted loop`) bleiben,
  wie sie sind. Einzelne Elemente nehmt ihr mit `data-videojs="off"` aus.

Die Umwandlung passiert im Ausgabefilter, vor dem von consent_kit. Stylesheet und Modul kommen nur auf Seiten mit Player.

![Einstellungen: Videos aus Editoren und Datenschutz](https://raw.githubusercontent.com/FriendsOfREDAXO/videojs/assets/backend-einstellungen.png)

## Datenschutz und consent_kit

Mit consent_kit (ab 1.9) erscheinen YouTube und Vimeo im 2-Klick-Platzhalter. Erst nach „Inhalt einmal laden“ oder
„immer erlauben“ entsteht der Player – und auch dann lädt der Anbieter erst beim Abspielen. Das Standbild im
Platzhalter liefert consent_kit vom eigenen Server; der Browser fragt dabei nicht bei YouTube oder Vimeo an.

| Vor der Einwilligung | Nach „Inhalt einmal laden“ |
|---|---|
| ![YouTube im Platzhalter von consent_kit, mit Standbild vom eigenen Server](https://raw.githubusercontent.com/FriendsOfREDAXO/videojs/assets/youtube-platzhalter.jpg) | ![YouTube-Player mit Standbild – YouTube lädt erst beim Abspielen](https://raw.githubusercontent.com/FriendsOfREDAXO/videojs/assets/youtube-player.jpg) |

Ohne consent_kit lädt der Player YouTube/Vimeo ebenfalls erst beim Klick auf „Abspielen“. Ob das für eure Website
reicht, entscheidet eure Datenschutzberatung.

## Gestaltung

Unter **Video.js → Gestaltung** stellt ihr das Aussehen aller Player ein – mit Vorschau an echten Videos und Audios aus
dem Medienpool, auf hellem und dunklem Hintergrund:

- **Aussehen:** *Milchglas* (Bedienleiste halbtransparent über dem Bild, Standard von Video.js) oder *Neutral* (schlicht, flach)
- **Akzentfarbe** und **Schrift auf Akzentfarbe**, **Rahmen**, **Fokusrahmen**
- **Ecken**, **Größe der Bedienelemente** (z. B. 18px für größere Schaltflächen), **Schrift**

Leere Felder behalten den Standard: eckig, Standbild und Video füllen den Player ohne Balken. Ungültige Werte werden markiert und nicht gespeichert.

![Gestaltung: Aussehen, Farben, Ecken und Größe mit Live-Vorschau](https://raw.githubusercontent.com/FriendsOfREDAXO/videojs/assets/backend-gestaltung.png)

Die Gestaltung landet als kleine Datei (`assets/addons/videojs/design/videojs-design-{prüfsumme}.css`) im Seitenkopf –
nur auf Seiten mit Player und ohne Inline-Styles, also auch mit strenger Content-Security-Policy. Dieselben
Variablen lassen sich auch im Stylesheet der Website setzen, etwa je Bereich:

```css
:root {
    --videojs-accent: #0071a5;     /* Fortschritt, aktive Elemente */
    --videojs-radius: 8px;         /* Ecken */
    --videojs-scale: 18px;         /* Größe der Bedienelemente */
    --videojs-font: inherit;       /* Schrift */
    --videojs-fit: contain;        /* ganzes Bild zeigen, ggf. mit Balken (Standard: cover) */
}
```

## Installation

Im Installer „videojs“ laden, installieren, aktivieren. Optional consent_kit (für YouTube/Vimeo) und das Metainfo-AddOn
(für das Feld „Vorschaubild (Video)“).

Voraussetzungen: REDAXO ab 5.18, PHP ab 8.4.

## Entwicklung

Der Kern liegt unter `lib/videojs_base/`, das Bundle unter `assets/dist/` – beides unverändert aus einem Release von
klxm/videojs_base. Aktualisieren: Release-Tag des Kerns auschecken und `tools/update-core.sh /pfad/zu/videojs_base`
ausführen. Änderungen am Player bitte im Kern vorschlagen.

## Lizenz

[MIT](LICENSE), Friends Of REDAXO. Das Bundle enthält Video.js (Apache-2.0) und Lit (BSD-3-Clause), siehe
[THIRD-PARTY-NOTICES.md](THIRD-PARTY-NOTICES.md).
