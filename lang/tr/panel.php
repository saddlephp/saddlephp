<?php

return [
    // Frontend keys (rendered by vue-i18n) use {brace} interpolation.
    'actions' => [
        'save' => 'Değişiklikleri kaydet',
        'cancel' => 'İptal',
        'create' => 'Yeni {resource}',
        'back' => 'Geri',
        'edit' => 'Düzenle',
        'edit_record' => '{title} düzenle',
        'export' => 'Dışa aktar',
        'import' => 'İçe aktar',
    ],
    'rows' => [
        'view' => 'Görüntüle',
        'edit' => 'Düzenle',
        'delete' => 'Sil',
        'restore' => 'Geri yükle',
        'force_delete' => 'Kalıcı olarak sil',
    ],
    'index' => [
        'empty' => 'Ağılda henüz bir şey yok.',
        'search' => 'Ara…',
    ],
    'booleans' => [
        'yes' => 'Evet',
        'no' => 'Hayır',
        'unknown' => 'Bilinmiyor',
    ],
    'confirm' => [
        'delete' => '{title} silinsin mi?',
        'force_delete' => '{title} kalıcı olarak silinsin mi?',
        'default' => 'Emin misiniz?',
        'irreversible' => 'Bu işlem geri alınamaz.',
        'label' => 'Onayla',
    ],
    'notifications' => [
        'title' => 'Bildirimler',
        'mark_all' => 'Tümünü okundu işaretle',
        'empty' => 'Her şey sakin.',
    ],
    'pagination' => [
        'previous' => 'Önceki sayfa',
        'next' => 'Sonraki sayfa',
    ],
    'filters' => [
        'all' => 'Tümü',
    ],
    'bulk' => [
        'selected' => '{count} seçildi',
        'select_all' => 'Tümünü seç',
        'select_row' => '{title} seç',
        'clear' => 'Temizle',
    ],
    'fields' => [
        'clear' => 'Temizle',
        'no_matches' => 'Eşleşme yok',
        'picked' => 'Seçilen: {name}',
    ],
    'markdown' => [
        'bold' => 'Kalın',
        'italic' => 'İtalik',
        'link' => 'Bağlantı',
        'list' => 'Madde işaretli liste',
    ],
    'import' => [
        'hint' => 'CSV başlıkları alan adlarıyla eşleşmelidir: {fields}.',
    ],
    'theme' => [
        'light' => 'Açık',
        'dark' => 'Koyu',
        'system' => 'Sistem',
    ],
    'tenancy' => [
        'new' => 'Yeni çalışma alanı',
        'switch' => 'Çalışma alanı değiştir',
    ],
    'dialog' => [
        'close' => 'Kapat',
    ],
    'errors' => [
        'load' => 'Yüklenemedi. Lütfen tekrar deneyin.',
    ],

    // Backend keys (rendered by Laravel __()) use :colon interpolation.
    'flash' => [
        'created' => ':resource oluşturuldu.',
        'updated' => ':resource güncellendi.',
        'deleted' => ':resource silindi.',
        'restored' => ':resource geri yüklendi.',
        'force_deleted' => ':resource kalıcı olarak silindi.',
        'imported' => ':created kayıt içe aktarıldı (:skipped atlandı).',
    ],
];
