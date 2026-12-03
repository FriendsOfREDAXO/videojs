# Video.js für REDAXO

Der Videoplayer [Video.js 10](https://videojs.org) für REDAXO 5: Videos und Audios aus dem Medienpool, HLS-Streams,
YouTube und Vimeo – barrierefrei, mit deutscher Oberfläche und datenschutzfreundlich. Arbeitet mit
[consent_kit](https://github.com/FriendsOfREDAXO/consent_kit) zusammen und macht aus Videos in TinyMCE und CKEditor 5
automatisch Player.

![Video-Player mit Standbild aus dem Medienpool](https://raw.githubusercontent.com/FriendsOfREDAXO/videojs/assets/player-poster.jpg)

## Was es kann

- **Medienpool:** Zu `film.mp4` werden gleichnamige Dateien automatisch übernommen – Standbild, Untertitel, Kapitel,
  weitere Fassungen. Das Seitenverhältnis kommt aus den Maßen der Datei.
- **Audio** (MP3, M4A, OGG, WAV, FLAC …) mit eigenem, schmalen Player
- **HLS** (`.m3u8`) für Streams
- **YouTube und Vimeo:** Vor dem Abspielen geht nichts an den Anbieter. Mit consent_kit erscheint der Player erst nach
  Einwilligung im Platzhalter, der das Standbild des Videos über den eigenen Server zeigt. YouTube läuft über
  `youtube-nocookie.com`.
- **Untertitel, Kapitel, Vorschaubilder** auf der Zeitleiste
- **Editor-Inhalte:** Videos aus TinyMCE (Plugin for_oembed, Medien-Dialog) und CKEditor 5 werden zu Playern
- **Gestaltung** im Backend mit Live-Vorschau; eckig und ohne Balken als Standard
- **Backend:** Vorschau im Medienpool und in [mediaplace](https://github.com/FriendsOfREDAXO/mediaplace)
- Oberfläche in der Sprache der Seite, Tastaturbedienung, Fokusrahmen, keine Inline-Stile (CSP)

![Wiedergabe mit Untertiteln](https://raw.githubusercontent.com/FriendsOfREDAXO/videojs/assets/player-untertitel.jpg)

![Audio-Player](https://raw.githubusercontent.com/FriendsOfREDAXO/videojs/assets/player-audio.png)

## Installation

Im Installer „videojs“ laden, installieren, aktivieren. Optional:

- **consent_kit** (ab 1.9) – Einwilligung für YouTube/Vimeo, Standbild vom eigenen Server
- **metainfo** – Feld „Vorschaubild (Video)“ im Medienpool
- **mediaplace** (ab 3.6) – Player in der Videovorschau des Detail-Panels

Voraussetzungen: REDAXO ab 5.18, PHP ab 8.4. Mehr ist nicht einzurichten: Stylesheet und Player-Modul kommen von selbst
auf Seiten, die einen Player enthalten – und nur dort.

## Verwendung in Modulen und Templates: `REX_VIDEOJS`

```
REX_VIDEOJS[src="film.mp4"]
REX_VIDEOJS[src="REX_MEDIA[1]" title="REX_VALUE[1]"]
REX_VIDEOJS[src="https://www.youtube.com/watch?v=aqz-KE-bpKQ" title="Interview"]
REX_VIDEOJS[src="https://vimeo.com/76979871" title="Making-of"]
REX_VIDEOJS[src="podcast.mp3" title="Folge 12"]
REX_VIDEOJS[src="https://cdn.example.org/live/index.m3u8" title="Livestream"]
REX_VIDEOJS[src="film.mp4" captions="film.de.vtt" lang="de" chapters="film.kapitel.vtt"]
REX_VIDEOJS[src="hochkant.mp4" ratio="9/16" skin="neutral" class="mein-player"]
REX_VIDEOJS[src="loop.mp4" ambient="1"]
```

| Argument | Bedeutung |
|---|---|
| `src` | **Pflicht.** Medienpool-Name, Adresse einer Datei, HLS-Adresse, YouTube- oder Vimeo-Link |
| `title` | Titel – wichtig für Screenreader (Standard: Titel im Medienpool) |
| `poster` | Standbild: Medienpool-Name oder Adresse (Standard: siehe [Dateien im Medienpool](#dateien-im-medienpool)) |
| `ratio` | Seitenverhältnis: `16/9`, `4/3`, `1/1`, `9/16`, `21/9`, `3/2`. Standard: aus den Maßen der Datei, sonst `16/9` |
| `captions` | Untertitel-Datei (VTT), wird standardmäßig eingeschaltet |
| `lang` | Sprache von `captions`/`chapters` (Standard: Sprache der Seite) |
| `chapters` | Kapitel-Datei (VTT) |
| `thumbnails` | Vorschaubilder für die Zeitleiste (VTT mit `bild.jpg#xywh=…`) |
| `skin` | `default` (Milchglas) oder `neutral` (schlicht) – überschreibt die Einstellung der Gestaltung |
| `class` | zusätzliche CSS-Klassen am Player |
| `ambient` | `1`: stumme Endlosschleife, startet von selbst (Hintergrundvideo) |

Alle Werte dürfen andere REX-Variablen enthalten. Ist `src` leer oder kein abspielbares Format, gibt `REX_VIDEOJS`
nichts aus – praktisch für optionale Felder.

## Verwendung in PHP

```php
use FriendsOfRedaxo\VideoJs\VideoJs;

// das Einfachste: Datei aus dem Medienpool, Titel aus dem Medienpool
echo VideoJs::player('film.mp4')->html();

// mit Titel und allen Angaben selbst gesetzt
echo VideoJs::player('film.mp4', 'Trailer')
    ->poster('film-standbild.jpg')
    ->captions('film.de.vtt', 'de', 'Deutsch', true)   // true = standardmäßig an
    ->subtitles('film.en.vtt', 'en', 'English')
    ->chapters('film.kapitel.vtt', 'de')
    ->thumbnails('film.storyboard.vtt')
    ->ratio('21/9')
    ->html();

// YouTube/Vimeo – mit consent_kit automatisch im Platzhalter
echo VideoJs::player('https://youtu.be/aqz-KE-bpKQ?t=90', 'Interview ab 1:30')->html();

// Audio, HLS
echo VideoJs::player('folge-12.mp3', 'Podcast, Folge 12')->html();
echo VideoJs::player('https://cdn.example.org/live/index.m3u8', 'Livestream')->html();

// eigene Adressen und mehrere Fassungen – der Browser nimmt die erste, die er abspielen kann
echo VideoJs::player('/media/vortrag.webm', 'Vortrag')
    ->source('/media/vortrag.mp4', 'video/mp4')
    ->source('/media/vortrag-klein.mp4', 'video/mp4', '(max-width: 640px)')
    ->html();

// Hintergrundvideo: stumm, Schleife, startet selbst
echo VideoJs::player('wellen.mp4')->ambient()->html();
```

`html()` gibt eine leere Zeichenkette zurück, wenn die Quelle nicht abspielbar ist (unbekanntes Format, Datei fehlt).

| Methode | Wirkung |
|---|---|
| `VideoJs::player($quelle, $titel = '')` | Player für Medienpool-Name, Adresse, YouTube-/Vimeo-Link |
| `->title($text)` | Titel (Screenreader, Platzhalter von consent_kit) |
| `->poster($bild)` | Standbild: Medienpool-Name oder Adresse |
| `->ratio('4/3')` | Seitenverhältnis (sonst aus den Maßen der Datei, sonst 16/9) |
| `->source($url, $typ, $media)` | weitere Fassung; `$media` z. B. `(max-width: 640px)` |
| `->captions($vtt, $sprache, $label, $an)` | Untertitel für Hörgeschädigte (inkl. Geräusche) |
| `->subtitles($vtt, $sprache, $label, $an)` | Untertitel (Übersetzung) |
| `->chapters($vtt, $sprache)` | Kapitel |
| `->thumbnails($vtt)` | Vorschaubilder auf der Zeitleiste |
| `->track($art, $vtt, $sprache, $label, $an)` | beliebige Spur (`captions`, `subtitles`, `chapters`, `descriptions`, `metadata`) |
| `->skin('neutral')` | Aussehen für diesen Player |
| `->lang('en')` | Sprache der Bedienung (Standard: Sprache der Seite) |
| `->ambient()` | stumme Endlosschleife, startet selbst, ohne Bedienung im Vordergrund |
| `->loop()`, `->muted()` | Schleife, stumm |
| `->preload('none')` | `none`, `metadata` (Standard), `auto`; YouTube/Vimeo immer `none` |
| `->audio()` | Audio-Player erzwingen (z. B. für eine MP4 nur mit Ton) |
| `->addClass('a b')`, `->id('x')` | CSS-Klassen, ID |
| `->crossorigin(true)` | CORS erzwingen (sonst automatisch, wenn Spuren von fremder Adresse kommen) |
| `->html()` | fertiges Markup |

### In YForm, Fragmenten und anderen AddOns

```php
// YForm-Datensatz mit Medienpool-Datei
echo VideoJs::player((string) $dataset->getValue('video'), (string) $dataset->getValue('name'))->html();

// eigenes AddOn, das videojs nutzt, wenn es installiert ist
if (rex_addon::get('videojs')->isAvailable()) {
    echo \FriendsOfRedaxo\VideoJs\VideoJs::player($datei)->html();
} else {
    echo '<video controls src="' . rex_escape(rex_url::media($datei)) . '"></video>';
}
```

Der Player funktioniert auch, wenn er später per Ajax in die Seite kommt. Im Backend lädt videojs sein Modul dann von
selbst nach. Im Frontend muss die Seite beim ersten Laden schon einen Player enthalten – oder ihr bindet Stylesheet und
Modul selbst ein:

```php
<link rel="stylesheet" href="<?= rex_url::addonAssets('videojs', 'dist/videojs.css') ?>">
<script type="module" src="<?= rex_url::addonAssets('videojs', 'dist/videojs.js') ?>"></script>
```

## Verwendung in HTML und Editoren

Der Ausgabefilter wandelt im Frontend folgendes HTML in Player um – egal ob es aus einem Editor, einem Modul oder einem
Template kommt:

```html
<!-- CKEditor 5, TinyMCE mit for_oembed: eingefügte YouTube-/Vimeo-Adresse -->
<figure class="media"><oembed url="https://www.youtube.com/watch?v=aqz-KE-bpKQ"></oembed></figure>

<!-- Medien-Dialog von TinyMCE oder eigenes HTML: <video> mit Bedienelementen -->
<video controls src="/media/film.mp4" poster="/media/film.jpg" title="Trailer">
    <track kind="captions" src="/media/film.de.vtt" srclang="de" label="Deutsch" default>
</video>

<!-- mehrere Quellen, Schleife, stumm -->
<video controls loop muted>
    <source src="/media/film.webm" type="video/webm">
    <source src="/media/film.mp4" type="video/mp4">
</video>
```

Unverändert bleiben:

- `<video>` **ohne** `controls` – das sind Hintergrund- und Deko-Videos (`autoplay muted loop playsinline`)
- alles mit `data-videojs="off"` (oder `data-no-videojs`), z. B. `<video controls data-videojs="off" …>`
- YouTube-/Vimeo-**iframes**, solange in den Einstellungen nicht anders gewählt (consent_kit sperrt sie ohnehin)
- Inhalte in `<template>`, `<noscript>`, `<textarea>` und bestehende Player

`poster`, `title`, `loop`, `muted`, `<source>` und `<track>` werden übernommen. Die Umwandlung läuft vor dem Filter von
consent_kit; YouTube und Vimeo landen dadurch im Platzhalter.

![Einstellungen: Videos aus Editoren und Datenschutz](https://raw.githubusercontent.com/FriendsOfREDAXO/videojs/assets/backend-einstellungen.png)

Das erzeugte Markup sieht so aus. Ihr könnt es auch selbst schreiben, müsst dann aber Stylesheet und Modul einbinden (siehe oben):

```html
<media-i18n lang="de">
  <video-player class="videojs-player videojs-player--r16-9" poster="/media/film.jpg">
    <video-skin class="videojs-player__skin">
      <video src="/media/film.mp4" preload="metadata" playsinline title="Trailer"></video>
    </video-skin>
  </video-player>
</media-i18n>
```

## Dateien im Medienpool

Zu einem Video `film.mp4` sucht der Player gleichnamige Dateien und nimmt sie mit – im Modul ist dafür nichts anzugeben:

| Datei | wird zu |
|---|---|
| `film.webm` | zweite Fassung (der Browser wählt) |
| `film.mobile.mp4` | Fassung für schmale Bildschirme (bis 640 px) |
| `film.jpg`, `film.webp`, `film.png` | Standbild – oder das Metainfo-Feld **Vorschaubild (Video)** |
| `film.de.vtt`, `film.en.vtt` … | Untertitel je Sprache |
| `film.vtt` | Untertitel in der Sprache der Seite |
| `film.chapters.de.vtt` | Kapitel |

Den Titel nimmt der Player aus dem Titel des Mediums, das Seitenverhältnis aus Breite und Höhe. In der Detailansicht des
Medienpools erscheint eine Vorschau:

![Medienpool: Vorschau des Players und Feld „Vorschaubild (Video)“](https://raw.githubusercontent.com/FriendsOfREDAXO/videojs/assets/backend-medienpool.png)

Mit [mediaplace](https://github.com/FriendsOfREDAXO/mediaplace) (ab 3.6) spielt das Detail-Panel Videos ebenfalls im Player ab:

![mediaplace: Video im Player des Detail-Panels](https://raw.githubusercontent.com/FriendsOfREDAXO/videojs/assets/backend-mediaplace.png)

## Datenschutz und consent_kit

Mit consent_kit (ab 1.9) erscheinen YouTube und Vimeo im 2-Klick-Platzhalter. Erst nach „Inhalt einmal laden“ oder
„immer erlauben“ entsteht der Player – und auch dann lädt der Anbieter erst beim Abspielen. Das Standbild im
Platzhalter liefert consent_kit vom eigenen Server; der Browser fragt dabei nicht bei YouTube oder Vimeo an.
Aussehen und Texte des Platzhalters stellt ihr in consent_kit ein.

| Vor der Einwilligung | Nach „Inhalt einmal laden“ |
|---|---|
| ![YouTube im Platzhalter von consent_kit, mit Standbild vom eigenen Server](https://raw.githubusercontent.com/FriendsOfREDAXO/videojs/assets/youtube-platzhalter.jpg) | ![YouTube-Player mit Standbild – YouTube lädt erst beim Abspielen](https://raw.githubusercontent.com/FriendsOfREDAXO/videojs/assets/youtube-player.jpg) |

Ohne consent_kit lädt der Player YouTube/Vimeo ebenfalls erst beim Klick auf „Abspielen“. Ob das für eure Website
reicht, entscheidet eure Datenschutzberatung. In den Einstellungen lässt sich die Zusammenarbeit mit consent_kit abschalten.

## Gestaltung

Unter **Video.js → Gestaltung** stellt ihr das Aussehen aller Player ein – mit Vorschau an echten Videos und Audios aus
dem Medienpool, auf hellem und dunklem Hintergrund:

- **Aussehen:** *Milchglas* (Bedienleiste halbtransparent über dem Bild, Standard von Video.js) oder *Neutral* (schlicht, flach)
- **Akzentfarbe** und **Schrift auf Akzentfarbe**, **Rahmen**, **Fokusrahmen**
- **Ecken**, **Größe der Bedienelemente** (z. B. 18px für größere Schaltflächen), **Schrift**
- **Bildausschnitt:** *Füllen* (ohne Balken, Standard) oder *Ganz zeigen* (ggf. mit Balken)

Leere Felder behalten den Standard: eckig, Standbild und Video füllen den Player ohne Balken. Ungültige Werte werden
markiert und nicht gespeichert.

![Gestaltung: Aussehen, Farben, Ecken und Größe mit Live-Vorschau](https://raw.githubusercontent.com/FriendsOfREDAXO/videojs/assets/backend-gestaltung.png)

Die Gestaltung landet als kleine Datei (`assets/addons/videojs/design/videojs-design-{prüfsumme}.css`) im Seitenkopf –
nur auf Seiten mit Player und ohne Inline-Styles, also auch mit strenger Content-Security-Policy.

### Im eigenen Stylesheet

Dieselben Variablen wirken auch im CSS der Website – global oder je Bereich:

```css
:root {
    --videojs-accent: #0071a5;       /* Fortschritt, Lautstärke, aktive Schaltflächen */
    --videojs-accent-text: #fff;     /* Schrift auf der Akzentfarbe */
    --videojs-radius: 8px;           /* Ecken (Standard 0px) */
    --videojs-border: #d0d7de;       /* feine Linie um den Player */
    --videojs-focus: #ffbf47;        /* Fokusrahmen bei Tastaturbedienung */
    --videojs-scale: 18px;           /* Größe der Bedienelemente (Standard 16px) */
    --videojs-font: inherit;         /* Schrift */
    --videojs-fit: contain;          /* ganzes Bild zeigen, ggf. mit Balken (Standard: cover) */
}

/* nur im Footer runde Ecken */
.footer .videojs-player { --videojs-radius: 1rem; }
```

Klassen am Player: `videojs-player`, `videojs-player--r16-9` (bzw. `--r4-3`, `--r1-1`, `--r9-16`, `--r21-9`, `--r3-2`),
`videojs-player--audio`, `videojs-player__skin`, dazu eure Klassen aus `class`/`addClass()`. Hochkant-Videos (`9/16`)
werden höchstens 85 % der Fensterhöhe hoch und mittig gesetzt.

## Häufige Fragen

**Das Video zeigt nur einen Link „… (DASH)“.** DASH (`.mpd`) ist nicht im Player enthalten. Bitte als HLS oder MP4 ausliefern.

**Untertitel von einem anderen Server laden nicht.** Der Server muss CORS erlauben (`Access-Control-Allow-Origin`).
Der Player setzt `crossorigin` dann automatisch.

**Ein Hintergrundvideo wurde zum Player.** Es hat `controls` – entfernen oder `data-videojs="off"` setzen.

**Ich will in einem Bereich keine Umwandlung.** `data-videojs="off"` am Element, oder in den Einstellungen die Umwandlung
von `<video>` ausschalten.

## Entwicklung

Der Player-Teil ist der gemeinsame Kern [klxm/videojs_base](https://github.com/KLXM/videojs_base), den auch die
Fassung für REDAXO 6 und KLXM Studio nutzt. Er liegt unter `lib/videojs_base/`, das Bundle unter `assets/dist/` – beides
unverändert aus einem Release des Kerns. Aktualisieren: Release-Tag des Kerns auschecken und
`tools/update-core.sh /pfad/zu/videojs_base` ausführen. Änderungen am Player bitte im Kern vorschlagen.

## Lizenz

[MIT](LICENSE), Friends Of REDAXO. Das Bundle enthält Video.js (Apache-2.0) und Lit (BSD-3-Clause), siehe
[THIRD-PARTY-NOTICES.md](THIRD-PARTY-NOTICES.md).
