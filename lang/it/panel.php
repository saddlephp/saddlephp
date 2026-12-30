<?php

return [
    // Frontend keys (rendered by vue-i18n) use {brace} interpolation.
    'actions' => [
        'save' => 'Salva modifiche',
        'cancel' => 'Annulla',
        'create' => 'Nuovo {resource}',
        'back' => 'Indietro',
        'edit' => 'Modifica',
        'edit_record' => 'Modifica {title}',
        'export' => 'Esporta',
        'import' => 'Importa',
    ],
    'rows' => [
        'view' => 'Visualizza',
        'edit' => 'Modifica',
        'delete' => 'Elimina',
        'restore' => 'Ripristina',
        'force_delete' => 'Elimina definitivamente',
    ],
    'index' => [
        'empty' => 'Ancora niente nel recinto.',
        'search' => 'Cerca…',
    ],
    'booleans' => [
        'yes' => 'Sì',
        'no' => 'No',
        'unknown' => 'Sconosciuto',
    ],
    'confirm' => [
        'delete' => 'Eliminare {title}?',
        'force_delete' => 'Eliminare definitivamente {title}?',
        'default' => 'Sei sicuro?',
        'irreversible' => 'Questa azione non può essere annullata.',
        'label' => 'Conferma',
    ],
    'notifications' => [
        'title' => 'Notifiche',
        'mark_all' => 'Segna tutto come letto',
        'empty' => 'Tutto tranquillo.',
    ],
    'pagination' => [
        'previous' => 'Pagina precedente',
        'next' => 'Pagina successiva',
    ],
    'filters' => [
        'all' => 'Tutti',
    ],
    'bulk' => [
        'selected' => '{count} selezionati',
        'select_all' => 'Seleziona tutto',
        'select_row' => 'Seleziona {title}',
        'clear' => 'Cancella',
    ],
    'fields' => [
        'clear' => 'Cancella',
        'no_matches' => 'Nessun risultato',
        'picked' => 'Selezionato: {name}',
    ],
    'markdown' => [
        'bold' => 'Grassetto',
        'italic' => 'Corsivo',
        'link' => 'Link',
        'list' => 'Elenco puntato',
    ],
    'import' => [
        'hint' => 'Le intestazioni CSV devono corrispondere ai nomi dei campi: {fields}.',
    ],
    'theme' => [
        'light' => 'Chiaro',
        'dark' => 'Scuro',
        'system' => 'Sistema',
    ],
    'tenancy' => [
        'new' => 'Nuovo spazio di lavoro',
        'switch' => 'Cambia spazio di lavoro',
    ],
    'dialog' => [
        'close' => 'Chiudi',
    ],
    'errors' => [
        'load' => 'Caricamento non riuscito. Riprova.',
    ],

    // Backend keys (rendered by Laravel __()) use :colon interpolation.
    'flash' => [
        'created' => ':resource creato.',
        'updated' => ':resource aggiornato.',
        'deleted' => ':resource eliminato.',
        'restored' => ':resource ripristinato.',
        'force_deleted' => ':resource eliminato definitivamente.',
        'imported' => 'Importati :created record (:skipped ignorati).',
    ],
];
