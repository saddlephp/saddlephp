<?php

return [
    // Frontend keys (rendered by vue-i18n) use {brace} interpolation.
    'actions' => [
        'save' => 'Сохранить изменения',
        'cancel' => 'Отмена',
        'create' => 'Создать {resource}',
        'back' => 'Назад',
        'edit' => 'Изменить',
        'edit_record' => 'Изменить {title}',
        'export' => 'Экспорт',
        'import' => 'Импорт',
    ],
    'rows' => [
        'view' => 'Просмотр',
        'edit' => 'Изменить',
        'delete' => 'Удалить',
        'restore' => 'Восстановить',
        'force_delete' => 'Удалить навсегда',
    ],
    'index' => [
        'empty' => 'В загоне пока пусто.',
        'search' => 'Поиск…',
    ],
    'booleans' => [
        'yes' => 'Да',
        'no' => 'Нет',
        'unknown' => 'Неизвестно',
    ],
    'confirm' => [
        'delete' => 'Удалить {title}?',
        'force_delete' => 'Удалить {title} навсегда?',
        'default' => 'Вы уверены?',
        'irreversible' => 'Это действие нельзя отменить.',
        'label' => 'Подтвердить',
    ],
    'notifications' => [
        'title' => 'Уведомления',
        'mark_all' => 'Отметить все как прочитанные',
        'empty' => 'Всё спокойно.',
    ],
    'pagination' => [
        'previous' => 'Предыдущая страница',
        'next' => 'Следующая страница',
    ],
    'filters' => [
        'all' => 'Все',
    ],
    'bulk' => [
        'selected' => 'Выбрано: {count}',
        'select_all' => 'Выбрать все',
        'select_row' => 'Выбрать {title}',
        'clear' => 'Очистить',
    ],
    'fields' => [
        'clear' => 'Очистить',
        'no_matches' => 'Ничего не найдено',
        'picked' => 'Выбрано: {name}',
    ],
    'markdown' => [
        'bold' => 'Полужирный',
        'italic' => 'Курсив',
        'link' => 'Ссылка',
        'list' => 'Маркированный список',
    ],
    'import' => [
        'hint' => 'Заголовки CSV должны совпадать с именами полей: {fields}.',
    ],
    'theme' => [
        'light' => 'Светлая',
        'dark' => 'Тёмная',
        'system' => 'Системная',
    ],
    'tenancy' => [
        'new' => 'Новое рабочее пространство',
        'switch' => 'Сменить рабочее пространство',
    ],
    'dialog' => [
        'close' => 'Закрыть',
    ],
    'errors' => [
        'load' => 'Не удалось загрузить. Попробуйте ещё раз.',
    ],

    // Backend keys (rendered by Laravel __()) use :colon interpolation.
    'flash' => [
        'created' => ':resource создан.',
        'updated' => ':resource обновлён.',
        'deleted' => ':resource удалён.',
        'restored' => ':resource восстановлен.',
        'force_deleted' => ':resource удалён навсегда.',
        'imported' => 'Импортировано записей: :created (пропущено: :skipped).',
    ],
];
