<?php

return [
    // Frontend keys (rendered by vue-i18n) use {brace} interpolation.
    'actions' => [
        'save' => '변경 사항 저장',
        'cancel' => '취소',
        'create' => '새 {resource}',
        'back' => '뒤로',
        'edit' => '편집',
        'edit_record' => '{title} 편집',
        'export' => '내보내기',
        'import' => '가져오기',
    ],
    'rows' => [
        'view' => '보기',
        'edit' => '편집',
        'delete' => '삭제',
        'restore' => '복원',
        'force_delete' => '영구 삭제',
    ],
    'index' => [
        'empty' => '아직 아무것도 없습니다.',
        'search' => '검색…',
    ],
    'booleans' => [
        'yes' => '예',
        'no' => '아니오',
        'unknown' => '알 수 없음',
    ],
    'confirm' => [
        'delete' => '{title}을(를) 삭제할까요?',
        'force_delete' => '{title}을(를) 영구 삭제할까요?',
        'default' => '확실합니까?',
        'irreversible' => '이 작업은 되돌릴 수 없습니다.',
        'label' => '확인',
    ],
    'notifications' => [
        'title' => '알림',
        'mark_all' => '모두 읽음으로 표시',
        'empty' => '조용합니다.',
    ],
    'pagination' => [
        'previous' => '이전 페이지',
        'next' => '다음 페이지',
    ],
    'filters' => [
        'all' => '전체',
    ],
    'bulk' => [
        'selected' => '{count}개 선택됨',
        'select_all' => '모두 선택',
        'select_row' => '{title} 선택',
        'clear' => '지우기',
    ],
    'fields' => [
        'clear' => '지우기',
        'no_matches' => '일치하는 항목 없음',
        'picked' => '선택됨: {name}',
    ],
    'markdown' => [
        'bold' => '굵게',
        'italic' => '기울임꼴',
        'link' => '링크',
        'list' => '글머리 기호 목록',
    ],
    'import' => [
        'hint' => 'CSV 헤더는 필드 이름과 일치해야 합니다: {fields}',
    ],
    'theme' => [
        'light' => '라이트',
        'dark' => '다크',
        'system' => '시스템',
    ],
    'tenancy' => [
        'new' => '새 워크스페이스',
        'switch' => '워크스페이스 전환',
    ],
    'dialog' => [
        'close' => '닫기',
    ],
    'errors' => [
        'load' => '불러오지 못했습니다. 다시 시도해 주세요.',
    ],

    // Backend keys (rendered by Laravel __()) use :colon interpolation.
    'flash' => [
        'created' => ':resource이(가) 생성되었습니다.',
        'updated' => ':resource이(가) 업데이트되었습니다.',
        'deleted' => ':resource이(가) 삭제되었습니다.',
        'restored' => ':resource이(가) 복원되었습니다.',
        'force_deleted' => ':resource이(가) 영구 삭제되었습니다.',
        'imported' => ':created개의 레코드를 가져왔습니다(:skipped개 건너뜀).',
    ],
];
