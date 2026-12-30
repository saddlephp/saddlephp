<?php

return [
    // Frontend keys (rendered by vue-i18n) use {brace} interpolation.
    'actions' => [
        'save' => 'Zapisz zmiany',
        'cancel' => 'Anuluj',
        'create' => 'Nowy {resource}',
        'back' => 'Wstecz',
        'edit' => 'Edytuj',
        'edit_record' => 'Edytuj {title}',
        'export' => 'Eksportuj',
        'import' => 'Importuj',
    ],
    'rows' => [
        'view' => 'Podgląd',
        'edit' => 'Edytuj',
        'delete' => 'Usuń',
        'restore' => 'Przywróć',
        'force_delete' => 'Usuń trwale',
    ],
    'index' => [
        'empty' => 'Na razie pusto w zagrodzie.',
        'search' => 'Szukaj…',
    ],
    'booleans' => [
        'yes' => 'Tak',
        'no' => 'Nie',
        'unknown' => 'Nieznane',
    ],
    'confirm' => [
        'delete' => 'Usunąć {title}?',
        'force_delete' => 'Trwale usunąć {title}?',
        'default' => 'Czy na pewno?',
        'irreversible' => 'Tej operacji nie można cofnąć.',
        'label' => 'Potwierdź',
    ],
    'notifications' => [
        'title' => 'Powiadomienia',
        'mark_all' => 'Oznacz wszystkie jako przeczytane',
        'empty' => 'Cisza i spokój.',
    ],
    'pagination' => [
        'previous' => 'Poprzednia strona',
        'next' => 'Następna strona',
    ],
    'filters' => [
        'all' => 'Wszystkie',
    ],
    'bulk' => [
        'selected' => 'Zaznaczono: {count}',
        'select_all' => 'Zaznacz wszystko',
        'select_row' => 'Zaznacz {title}',
        'clear' => 'Wyczyść',
    ],
    'fields' => [
        'clear' => 'Wyczyść',
        'no_matches' => 'Brak wyników',
        'picked' => 'Wybrano: {name}',
    ],
    'markdown' => [
        'bold' => 'Pogrubienie',
        'italic' => 'Kursywa',
        'link' => 'Link',
        'list' => 'Lista punktowana',
    ],
    'import' => [
        'hint' => 'Nagłówki CSV muszą odpowiadać nazwom pól: {fields}.',
    ],
    'theme' => [
        'light' => 'Jasny',
        'dark' => 'Ciemny',
        'system' => 'Systemowy',
    ],
    'tenancy' => [
        'new' => 'Nowy obszar roboczy',
        'switch' => 'Przełącz obszar roboczy',
    ],
    'dialog' => [
        'close' => 'Zamknij',
    ],
    'errors' => [
        'load' => 'Nie udało się wczytać. Spróbuj ponownie.',
    ],

    // Backend keys (rendered by Laravel __()) use :colon interpolation.
    'flash' => [
        'created' => 'Utworzono :resource.',
        'updated' => 'Zaktualizowano :resource.',
        'deleted' => 'Usunięto :resource.',
        'restored' => 'Przywrócono :resource.',
        'force_deleted' => 'Trwale usunięto :resource.',
        'imported' => 'Zaimportowano :created rekordów (pominięto :skipped).',
    ],
];
