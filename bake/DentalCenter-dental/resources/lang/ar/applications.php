<?php

return [
    'singular' => 'طلب',
    'plural'   => 'الطلبات',
    'application_list' => 'قائمة الطلبات',
    'add_application'  => 'إضافة طلب',
    'edit_application' => 'تعديل طلب',
    'show_application' => 'عرض الطلب',

    'fields' => [
        'id'         => 'المعرف',
        'user'       => 'المستخدم',
        'center'     => 'المركز',
        'type'       => 'نوع الطلب',
        'status'     => 'الحالة',
        'created_at' => 'تاريخ الإنشاء',
        'updated_at' => 'تاريخ التحديث',
    ],

    'types' => [
        'new'      => 'جديد',
        'renewal'  => 'تجديد',
    ],

    'status' => [
        'draft'           => 'مسودة',
        'precheck'        => 'فحص مبدئي',
        'intake'          => 'استلام',
        'review'          => 'قيد المراجعة',
        'inspection'      => 'تفتيش',
        'payment_pending' => 'في انتظار الدفع',
        'approved'        => 'مقبول',
        'licensed'        => 'مُرخص',
        'rejected'        => 'مرفوض',
    ],

    'yes'        => 'نعم',
    'no'         => 'لا',
    'select'     => 'اختر',
    'action'     => 'الإجراءات',
    'print'      => 'طباعة',
    'save'       => 'حفظ',
    'cancel'     => 'إلغاء',
];
