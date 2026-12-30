<?php

return [
    // Frontend keys (rendered by vue-i18n) use {brace} interpolation.
    'actions' => [
        'save' => 'حفظ التغييرات',
        'cancel' => 'إلغاء',
        'create' => '{resource} جديد',
        'back' => 'رجوع',
        'edit' => 'تعديل',
        'edit_record' => 'تعديل {title}',
        'export' => 'تصدير',
        'import' => 'استيراد',
    ],
    'rows' => [
        'view' => 'عرض',
        'edit' => 'تعديل',
        'delete' => 'حذف',
        'restore' => 'استعادة',
        'force_delete' => 'حذف نهائي',
    ],
    'index' => [
        'empty' => 'لا شيء في الحظيرة بعد.',
        'search' => 'بحث…',
    ],
    'booleans' => [
        'yes' => 'نعم',
        'no' => 'لا',
        'unknown' => 'غير معروف',
    ],
    'confirm' => [
        'delete' => 'حذف {title}؟',
        'force_delete' => 'حذف {title} نهائيًا؟',
        'default' => 'هل أنت متأكد؟',
        'irreversible' => 'لا يمكن التراجع عن هذا الإجراء.',
        'label' => 'تأكيد',
    ],
    'notifications' => [
        'title' => 'الإشعارات',
        'mark_all' => 'تعليم الكل كمقروء',
        'empty' => 'كل شيء هادئ.',
    ],
    'pagination' => [
        'previous' => 'الصفحة السابقة',
        'next' => 'الصفحة التالية',
    ],
    'filters' => [
        'all' => 'الكل',
    ],
    'bulk' => [
        'selected' => 'تم تحديد {count}',
        'select_all' => 'تحديد الكل',
        'select_row' => 'تحديد {title}',
        'clear' => 'مسح',
    ],
    'fields' => [
        'clear' => 'مسح',
        'no_matches' => 'لا توجد نتائج',
        'picked' => 'تم اختيار {name}',
    ],
    'markdown' => [
        'bold' => 'غامق',
        'italic' => 'مائل',
        'link' => 'رابط',
        'list' => 'قائمة نقطية',
    ],
    'import' => [
        'hint' => 'يجب أن تطابق عناوين ملف CSV أسماء الحقول: {fields}.',
    ],
    'theme' => [
        'light' => 'فاتح',
        'dark' => 'داكن',
        'system' => 'النظام',
    ],
    'tenancy' => [
        'new' => 'مساحة عمل جديدة',
        'switch' => 'تبديل مساحة العمل',
    ],
    'dialog' => [
        'close' => 'إغلاق',
    ],
    'errors' => [
        'load' => 'تعذّر التحميل. يُرجى المحاولة مرة أخرى.',
    ],

    // Backend keys (rendered by Laravel __()) use :colon interpolation.
    'flash' => [
        'created' => 'تم إنشاء :resource.',
        'updated' => 'تم تحديث :resource.',
        'deleted' => 'تم حذف :resource.',
        'restored' => 'تمت استعادة :resource.',
        'force_deleted' => 'تم حذف :resource نهائيًا.',
        'imported' => 'تم استيراد :created سجلات (تم تخطي :skipped).',
    ],
];
