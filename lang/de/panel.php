<?php

return [
    // Frontend keys (rendered by vue-i18n) use {brace} interpolation.
    'actions' => [
        'save' => 'Änderungen speichern',
        'cancel' => 'Abbrechen',
        'create' => 'Neu: {resource}',
        'back' => 'Zurück',
        'edit' => 'Bearbeiten',
        'edit_record' => '{title} bearbeiten',
        'export' => 'Exportieren',
        'import' => 'Importieren',
    ],
    'rows' => [
        'view' => 'Ansehen',
        'edit' => 'Bearbeiten',
        'delete' => 'Löschen',
        'restore' => 'Wiederherstellen',
        'force_delete' => 'Endgültig löschen',
    ],
    'index' => [
        'empty' => 'Noch nichts im Gehege.',
        'search' => 'Suchen…',
    ],
    'booleans' => [
        'yes' => 'Ja',
        'no' => 'Nein',
        'unknown' => 'Unbekannt',
    ],
    'confirm' => [
        'delete' => '{title} löschen?',
        'force_delete' => '{title} endgültig löschen?',
        'default' => 'Sind Sie sicher?',
        'irreversible' => 'Das kann nicht rückgängig gemacht werden.',
        'label' => 'Bestätigen',
    ],
    'notifications' => [
        'title' => 'Benachrichtigungen',
        'mark_all' => 'Alle als gelesen markieren',
        'empty' => 'Alles ruhig.',
    ],
    'pagination' => [
        'previous' => 'Vorherige Seite',
        'next' => 'Nächste Seite',
    ],
    'filters' => [
        'all' => 'Alle',
    ],
    'bulk' => [
        'selected' => '{count} ausgewählt',
        'select_all' => 'Alle auswählen',
        'select_row' => '{title} auswählen',
        'clear' => 'Leeren',
    ],
    'fields' => [
        'clear' => 'Leeren',
        'no_matches' => 'Keine Treffer',
        'picked' => 'Ausgewählt: {name}',
    ],
    'markdown' => [
        'bold' => 'Fett',
        'italic' => 'Kursiv',
        'link' => 'Link',
        'list' => 'Aufzählung',
    ],
    'import' => [
        'hint' => 'Die CSV-Spaltenüberschriften müssen den Feldnamen entsprechen: {fields}.',
    ],
    'theme' => [
        'light' => 'Hell',
        'dark' => 'Dunkel',
        'system' => 'System',
    ],
    'tenancy' => [
        'new' => 'Neuer Arbeitsbereich',
        'switch' => 'Arbeitsbereich wechseln',
    ],
    'dialog' => [
        'close' => 'Schließen',
    ],
    'errors' => [
        'load' => 'Laden fehlgeschlagen. Bitte versuchen Sie es erneut.',
    ],

    // Backend keys (rendered by Laravel __()) use :colon interpolation.
    'flash' => [
        'created' => ':resource erstellt.',
        'updated' => ':resource aktualisiert.',
        'deleted' => ':resource gelöscht.',
        'restored' => ':resource wiederhergestellt.',
        'force_deleted' => ':resource endgültig gelöscht.',
        'imported' => ':created Datensätze importiert (:skipped übersprungen).',
    ],
];
