<?php

return [
    // Frontend keys (rendered by vue-i18n) use {brace} interpolation.
    'actions' => [
        'save' => 'Save changes',
        'cancel' => 'Cancel',
        'create' => 'New {resource}',
        'back' => 'Back',
        'edit' => 'Edit',
        'edit_record' => 'Edit {title}',
        'export' => 'Export',
        'import' => 'Import',
    ],
    'rows' => [
        'view' => 'View',
        'edit' => 'Edit',
        'delete' => 'Delete',
        'restore' => 'Restore',
        'force_delete' => 'Delete permanently',
    ],
    'index' => [
        'empty' => 'Nothing in the corral yet.',
        'search' => 'Search…',
    ],
    // Cell states for boolean columns. `unknown` is deliberately distinct
    // from `no`: an em dash means "no value" everywhere in the panel.
    'booleans' => [
        'yes' => 'Yes',
        'no' => 'No',
        'unknown' => 'Unknown',
    ],
    'confirm' => [
        'delete' => 'Delete {title}?',
        'force_delete' => 'Permanently delete {title}?',
        'default' => 'Are you sure?',
        'irreversible' => 'This can\'t be undone, partner.',
        'label' => 'Confirm',
    ],
    'notifications' => [
        'title' => 'Notifications',
        'mark_all' => 'Mark all read',
        'empty' => 'All quiet.',
    ],
    'pagination' => [
        'previous' => 'Previous page',
        'next' => 'Next page',
    ],
    'filters' => [
        'all' => 'All',
    ],
    'bulk' => [
        'selected' => '{count} selected',
        'select_all' => 'Select all',
        'select_row' => 'Select {title}',
        'clear' => 'Clear',
    ],
    'fields' => [
        'clear' => 'Clear',
        'no_matches' => 'No matches',
        'picked' => 'Selected {name}',
    ],
    'markdown' => [
        'bold' => 'Bold',
        'italic' => 'Italic',
        'link' => 'Link',
        'list' => 'Bulleted list',
    ],
    'import' => [
        'hint' => 'CSV headers must match field names: {fields}.',
    ],
    'theme' => [
        'light' => 'Light',
        'dark' => 'Dark',
        'system' => 'System',
    ],
    'tenancy' => [
        'new' => 'New workspace',
        'switch' => 'Switch workspace',
    ],
    'dialog' => [
        'close' => 'Close',
    ],
    'errors' => [
        'load' => 'That didn\'t load. Please try again.',
    ],

    // Backend keys (rendered by Laravel __()) use :colon interpolation.
    'flash' => [
        'created' => ':resource created.',
        'updated' => ':resource updated.',
        'deleted' => ':resource deleted.',
        'restored' => ':resource restored.',
        'force_deleted' => ':resource permanently deleted.',
        'imported' => 'Imported :created records (:skipped skipped).',
    ],
];
