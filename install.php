<?php

// Metainfo-Feld „Vorschaubild“ für Videos im Medienpool (optional, nur wenn metainfo aktiv ist und es fehlt)
if (rex_addon::get('metainfo')->isAvailable() && function_exists('rex_metainfo_add_field')
    && 0 === rex_sql::factory()->setQuery('SELECT id FROM ' . rex::getTable('metainfo_field') . ' WHERE name = ?', ['med_poster'])->getRows()) {
    // Typ 6 = Medium (REX_MEDIA); Parameter: erlaubte Dateitypen und Vorschau
    rex_metainfo_add_field('translate:videojs_poster', 'med_poster', 10, '', 6, '', 'types="jpg,jpeg,png,webp,avif" preview="1"');
}
