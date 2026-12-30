<?php

return [
    // Frontend keys (rendered by vue-i18n) use {brace} interpolation.
    'actions' => [
        'save' => '変更を保存',
        'cancel' => 'キャンセル',
        'create' => '新規{resource}',
        'back' => '戻る',
        'edit' => '編集',
        'edit_record' => '{title}を編集',
        'export' => 'エクスポート',
        'import' => 'インポート',
    ],
    'rows' => [
        'view' => '表示',
        'edit' => '編集',
        'delete' => '削除',
        'restore' => '復元',
        'force_delete' => '完全に削除',
    ],
    'index' => [
        'empty' => 'まだ何もありません。',
        'search' => '検索…',
    ],
    'booleans' => [
        'yes' => 'はい',
        'no' => 'いいえ',
        'unknown' => '不明',
    ],
    'confirm' => [
        'delete' => '{title}を削除しますか？',
        'force_delete' => '{title}を完全に削除しますか？',
        'default' => 'よろしいですか？',
        'irreversible' => 'この操作は取り消せません。',
        'label' => '確認',
    ],
    'notifications' => [
        'title' => '通知',
        'mark_all' => 'すべて既読にする',
        'empty' => '通知はありません。',
    ],
    'pagination' => [
        'previous' => '前のページ',
        'next' => '次のページ',
    ],
    'filters' => [
        'all' => 'すべて',
    ],
    'bulk' => [
        'selected' => '{count}件選択中',
        'select_all' => 'すべて選択',
        'select_row' => '{title}を選択',
        'clear' => 'クリア',
    ],
    'fields' => [
        'clear' => 'クリア',
        'no_matches' => '一致する項目がありません',
        'picked' => '選択中: {name}',
    ],
    'markdown' => [
        'bold' => '太字',
        'italic' => '斜体',
        'link' => 'リンク',
        'list' => '箇条書き',
    ],
    'import' => [
        'hint' => 'CSVの見出しはフィールド名と一致している必要があります: {fields}',
    ],
    'theme' => [
        'light' => 'ライト',
        'dark' => 'ダーク',
        'system' => 'システム',
    ],
    'tenancy' => [
        'new' => '新しいワークスペース',
        'switch' => 'ワークスペースを切り替え',
    ],
    'dialog' => [
        'close' => '閉じる',
    ],
    'errors' => [
        'load' => '読み込めませんでした。もう一度お試しください。',
    ],

    // Backend keys (rendered by Laravel __()) use :colon interpolation.
    'flash' => [
        'created' => ':resourceを作成しました。',
        'updated' => ':resourceを更新しました。',
        'deleted' => ':resourceを削除しました。',
        'restored' => ':resourceを復元しました。',
        'force_deleted' => ':resourceを完全に削除しました。',
        'imported' => ':created件のレコードをインポートしました（:skipped件スキップ）。',
    ],
];
