<?php

// 1.0.0-beta.2: Akzentfarbe aus den Einstellungen in die Gestaltung übernehmen
$addon = rex_addon::get('videojs');
$accent = trim((string) $addon->getConfig('accent', ''));
if ('' !== $accent) {
    $design = (array) $addon->getConfig('design', []);
    $design += ['accent' => $accent];
    $addon->setConfig('design', $design);
}
$addon->removeConfig('accent');
// Gestaltung als Datei (ab 1.0.0-beta.2) – wird sonst beim ersten Seitenaufruf erzeugt
$addon->removeConfig('design_file');

include __DIR__ . '/install.php';
