<?php

return [
    // Frontend keys (rendered by vue-i18n) use {brace} interpolation.
    'actions' => [
        'save' => 'Enregistrer les modifications',
        'cancel' => 'Annuler',
        'create' => 'Nouveau {resource}',
        'back' => 'Retour',
        'edit' => 'Modifier',
        'edit_record' => 'Modifier {title}',
        'export' => 'Exporter',
        'import' => 'Importer',
    ],
    'rows' => [
        'view' => 'Voir',
        'edit' => 'Modifier',
        'delete' => 'Supprimer',
        'restore' => 'Restaurer',
        'force_delete' => 'Supprimer définitivement',
    ],
    'index' => [
        'empty' => 'Rien dans l\'enclos pour l\'instant.',
        'search' => 'Rechercher…',
    ],
    'booleans' => [
        'yes' => 'Oui',
        'no' => 'Non',
        'unknown' => 'Inconnu',
    ],
    'confirm' => [
        'delete' => 'Supprimer {title} ?',
        'force_delete' => 'Supprimer définitivement {title} ?',
        'default' => 'Êtes-vous sûr ?',
        'irreversible' => 'Cette action est irréversible.',
        'label' => 'Confirmer',
    ],
    'notifications' => [
        'title' => 'Notifications',
        'mark_all' => 'Tout marquer comme lu',
        'empty' => 'Tout est calme.',
    ],
    'pagination' => [
        'previous' => 'Page précédente',
        'next' => 'Page suivante',
    ],
    'filters' => [
        'all' => 'Tous',
    ],
    'bulk' => [
        'selected' => '{count} sélectionnés',
        'select_all' => 'Tout sélectionner',
        'select_row' => 'Sélectionner {title}',
        'clear' => 'Effacer',
    ],
    'fields' => [
        'clear' => 'Effacer',
        'no_matches' => 'Aucun résultat',
        'picked' => 'Sélectionné : {name}',
    ],
    'markdown' => [
        'bold' => 'Gras',
        'italic' => 'Italique',
        'link' => 'Lien',
        'list' => 'Liste à puces',
    ],
    'import' => [
        'hint' => 'Les en-têtes CSV doivent correspondre aux noms des champs : {fields}.',
    ],
    'theme' => [
        'light' => 'Clair',
        'dark' => 'Sombre',
        'system' => 'Système',
    ],
    'tenancy' => [
        'new' => 'Nouvel espace de travail',
        'switch' => 'Changer d\'espace de travail',
    ],
    'dialog' => [
        'close' => 'Fermer',
    ],
    'errors' => [
        'load' => 'Le chargement a échoué. Veuillez réessayer.',
    ],

    // Backend keys (rendered by Laravel __()) use :colon interpolation.
    'flash' => [
        'created' => ':resource créé.',
        'updated' => ':resource mis à jour.',
        'deleted' => ':resource supprimé.',
        'restored' => ':resource restauré.',
        'force_deleted' => ':resource supprimé définitivement.',
        'imported' => ':created enregistrements importés (:skipped ignorés).',
    ],
];
