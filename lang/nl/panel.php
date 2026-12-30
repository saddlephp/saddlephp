<?php

return [
    // Frontend keys (rendered by vue-i18n) use {brace} interpolation.
    'actions' => [
        'save' => 'Wijzigingen opslaan',
        'cancel' => 'Annuleren',
        'create' => 'Nieuwe {resource}',
        'back' => 'Terug',
        'edit' => 'Bewerken',
        'edit_record' => '{title} bewerken',
        'export' => 'Exporteren',
        'import' => 'Importeren',
    ],
    'rows' => [
        'view' => 'Bekijken',
        'edit' => 'Bewerken',
        'delete' => 'Verwijderen',
        'restore' => 'Herstellen',
        'force_delete' => 'Permanent verwijderen',
    ],
    'index' => [
        'empty' => 'Nog niets in de kraal.',
        'search' => 'Zoeken…',
    ],
    'booleans' => [
        'yes' => 'Ja',
        'no' => 'Nee',
        'unknown' => 'Onbekend',
    ],
    'confirm' => [
        'delete' => '{title} verwijderen?',
        'force_delete' => '{title} permanent verwijderen?',
        'default' => 'Weet je het zeker?',
        'irreversible' => 'Dit kan niet ongedaan worden gemaakt.',
        'label' => 'Bevestigen',
    ],
    'notifications' => [
        'title' => 'Meldingen',
        'mark_all' => 'Alles als gelezen markeren',
        'empty' => 'Alles rustig.',
    ],
    'pagination' => [
        'previous' => 'Vorige pagina',
        'next' => 'Volgende pagina',
    ],
    'filters' => [
        'all' => 'Alle',
    ],
    'bulk' => [
        'selected' => '{count} geselecteerd',
        'select_all' => 'Alles selecteren',
        'select_row' => '{title} selecteren',
        'clear' => 'Wissen',
    ],
    'fields' => [
        'clear' => 'Wissen',
        'no_matches' => 'Geen resultaten',
        'picked' => 'Geselecteerd: {name}',
    ],
    'markdown' => [
        'bold' => 'Vet',
        'italic' => 'Cursief',
        'link' => 'Link',
        'list' => 'Lijst met opsommingstekens',
    ],
    'import' => [
        'hint' => 'De CSV-kolomkoppen moeten overeenkomen met de veldnamen: {fields}.',
    ],
    'theme' => [
        'light' => 'Licht',
        'dark' => 'Donker',
        'system' => 'Systeem',
    ],
    'tenancy' => [
        'new' => 'Nieuwe werkruimte',
        'switch' => 'Van werkruimte wisselen',
    ],
    'dialog' => [
        'close' => 'Sluiten',
    ],
    'errors' => [
        'load' => 'Laden is mislukt. Probeer het opnieuw.',
    ],

    // Backend keys (rendered by Laravel __()) use :colon interpolation.
    'flash' => [
        'created' => ':resource aangemaakt.',
        'updated' => ':resource bijgewerkt.',
        'deleted' => ':resource verwijderd.',
        'restored' => ':resource hersteld.',
        'force_deleted' => ':resource permanent verwijderd.',
        'imported' => ':created records geïmporteerd (:skipped overgeslagen).',
    ],
];
