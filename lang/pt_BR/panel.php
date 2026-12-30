<?php

return [
    // Frontend keys (rendered by vue-i18n) use {brace} interpolation.
    'actions' => [
        'save' => 'Salvar alterações',
        'cancel' => 'Cancelar',
        'create' => 'Novo {resource}',
        'back' => 'Voltar',
        'edit' => 'Editar',
        'edit_record' => 'Editar {title}',
        'export' => 'Exportar',
        'import' => 'Importar',
    ],
    'rows' => [
        'view' => 'Ver',
        'edit' => 'Editar',
        'delete' => 'Excluir',
        'restore' => 'Restaurar',
        'force_delete' => 'Excluir permanentemente',
    ],
    'index' => [
        'empty' => 'Ainda não há nada no curral.',
        'search' => 'Buscar…',
    ],
    'booleans' => [
        'yes' => 'Sim',
        'no' => 'Não',
        'unknown' => 'Desconhecido',
    ],
    'confirm' => [
        'delete' => 'Excluir {title}?',
        'force_delete' => 'Excluir permanentemente {title}?',
        'default' => 'Tem certeza?',
        'irreversible' => 'Esta ação não pode ser desfeita.',
        'label' => 'Confirmar',
    ],
    'notifications' => [
        'title' => 'Notificações',
        'mark_all' => 'Marcar tudo como lido',
        'empty' => 'Tudo tranquilo.',
    ],
    'pagination' => [
        'previous' => 'Página anterior',
        'next' => 'Próxima página',
    ],
    'filters' => [
        'all' => 'Todos',
    ],
    'bulk' => [
        'selected' => '{count} selecionados',
        'select_all' => 'Selecionar tudo',
        'select_row' => 'Selecionar {title}',
        'clear' => 'Limpar',
    ],
    'fields' => [
        'clear' => 'Limpar',
        'no_matches' => 'Nenhum resultado',
        'picked' => 'Selecionado: {name}',
    ],
    'markdown' => [
        'bold' => 'Negrito',
        'italic' => 'Itálico',
        'link' => 'Link',
        'list' => 'Lista com marcadores',
    ],
    'import' => [
        'hint' => 'Os cabeçalhos do CSV devem corresponder aos nomes dos campos: {fields}.',
    ],
    'theme' => [
        'light' => 'Claro',
        'dark' => 'Escuro',
        'system' => 'Sistema',
    ],
    'tenancy' => [
        'new' => 'Novo espaço de trabalho',
        'switch' => 'Trocar de espaço de trabalho',
    ],
    'dialog' => [
        'close' => 'Fechar',
    ],
    'errors' => [
        'load' => 'Não foi possível carregar. Tente novamente.',
    ],

    // Backend keys (rendered by Laravel __()) use :colon interpolation.
    'flash' => [
        'created' => ':resource criado.',
        'updated' => ':resource atualizado.',
        'deleted' => ':resource excluído.',
        'restored' => ':resource restaurado.',
        'force_deleted' => ':resource excluído permanentemente.',
        'imported' => ':created registros importados (:skipped ignorados).',
    ],
];
