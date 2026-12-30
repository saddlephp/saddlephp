<?php

return [
    // Frontend keys (rendered by vue-i18n) use {brace} interpolation.
    'actions' => [
        'save' => 'Guardar cambios',
        'cancel' => 'Cancelar',
        'create' => 'Nuevo {resource}',
        'back' => 'Volver',
        'edit' => 'Editar',
        'edit_record' => 'Editar {title}',
        'export' => 'Exportar',
        'import' => 'Importar',
    ],
    'rows' => [
        'view' => 'Ver',
        'edit' => 'Editar',
        'delete' => 'Eliminar',
        'restore' => 'Restaurar',
        'force_delete' => 'Eliminar permanentemente',
    ],
    'index' => [
        'empty' => 'Aún no hay nada en el corral.',
        'search' => 'Buscar…',
    ],
    'booleans' => [
        'yes' => 'Sí',
        'no' => 'No',
        'unknown' => 'Desconocido',
    ],
    'confirm' => [
        'delete' => '¿Eliminar {title}?',
        'force_delete' => '¿Eliminar permanentemente {title}?',
        'default' => '¿Estás seguro?',
        'irreversible' => 'Esta acción no se puede deshacer.',
        'label' => 'Confirmar',
    ],
    'notifications' => [
        'title' => 'Notificaciones',
        'mark_all' => 'Marcar todo como leído',
        'empty' => 'Todo en calma.',
    ],
    'pagination' => [
        'previous' => 'Página anterior',
        'next' => 'Página siguiente',
    ],
    'filters' => [
        'all' => 'Todos',
    ],
    'bulk' => [
        'selected' => '{count} seleccionados',
        'select_all' => 'Seleccionar todo',
        'select_row' => 'Seleccionar {title}',
        'clear' => 'Borrar',
    ],
    'fields' => [
        'clear' => 'Borrar',
        'no_matches' => 'Sin resultados',
        'picked' => 'Seleccionado: {name}',
    ],
    'markdown' => [
        'bold' => 'Negrita',
        'italic' => 'Cursiva',
        'link' => 'Enlace',
        'list' => 'Lista con viñetas',
    ],
    'import' => [
        'hint' => 'Los encabezados del CSV deben coincidir con los nombres de los campos: {fields}.',
    ],
    'theme' => [
        'light' => 'Claro',
        'dark' => 'Oscuro',
        'system' => 'Sistema',
    ],
    'tenancy' => [
        'new' => 'Nuevo espacio de trabajo',
        'switch' => 'Cambiar de espacio de trabajo',
    ],
    'dialog' => [
        'close' => 'Cerrar',
    ],
    'errors' => [
        'load' => 'No se pudo cargar. Inténtalo de nuevo.',
    ],

    // Backend keys (rendered by Laravel __()) use :colon interpolation.
    'flash' => [
        'created' => ':resource creado.',
        'updated' => ':resource actualizado.',
        'deleted' => ':resource eliminado.',
        'restored' => ':resource restaurado.',
        'force_deleted' => ':resource eliminado permanentemente.',
        'imported' => 'Se importaron :created registros (:skipped omitidos).',
    ],
];
