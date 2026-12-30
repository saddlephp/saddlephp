<?php

return [
    // Frontend keys (rendered by vue-i18n) use {brace} interpolation.
    'actions' => [
        'save' => '保存更改',
        'cancel' => '取消',
        'create' => '新建{resource}',
        'back' => '返回',
        'edit' => '编辑',
        'edit_record' => '编辑{title}',
        'export' => '导出',
        'import' => '导入',
    ],
    'rows' => [
        'view' => '查看',
        'edit' => '编辑',
        'delete' => '删除',
        'restore' => '恢复',
        'force_delete' => '永久删除',
    ],
    'index' => [
        'empty' => '围栏里还空着。',
        'search' => '搜索…',
    ],
    'booleans' => [
        'yes' => '是',
        'no' => '否',
        'unknown' => '未知',
    ],
    'confirm' => [
        'delete' => '删除{title}？',
        'force_delete' => '永久删除{title}？',
        'default' => '确定吗？',
        'irreversible' => '此操作无法撤销。',
        'label' => '确认',
    ],
    'notifications' => [
        'title' => '通知',
        'mark_all' => '全部标记为已读',
        'empty' => '一切平静。',
    ],
    'pagination' => [
        'previous' => '上一页',
        'next' => '下一页',
    ],
    'filters' => [
        'all' => '全部',
    ],
    'bulk' => [
        'selected' => '已选择 {count} 项',
        'select_all' => '全选',
        'select_row' => '选择{title}',
        'clear' => '清除',
    ],
    'fields' => [
        'clear' => '清除',
        'no_matches' => '没有匹配项',
        'picked' => '已选择：{name}',
    ],
    'markdown' => [
        'bold' => '粗体',
        'italic' => '斜体',
        'link' => '链接',
        'list' => '项目符号列表',
    ],
    'import' => [
        'hint' => 'CSV 表头必须与字段名一致：{fields}。',
    ],
    'theme' => [
        'light' => '浅色',
        'dark' => '深色',
        'system' => '跟随系统',
    ],
    'tenancy' => [
        'new' => '新建工作区',
        'switch' => '切换工作区',
    ],
    'dialog' => [
        'close' => '关闭',
    ],
    'errors' => [
        'load' => '加载失败，请重试。',
    ],

    // Backend keys (rendered by Laravel __()) use :colon interpolation.
    'flash' => [
        'created' => '已创建:resource。',
        'updated' => '已更新:resource。',
        'deleted' => '已删除:resource。',
        'restored' => '已恢复:resource。',
        'force_deleted' => '已永久删除:resource。',
        'imported' => '已导入 :created 条记录（跳过 :skipped 条）。',
    ],
];
