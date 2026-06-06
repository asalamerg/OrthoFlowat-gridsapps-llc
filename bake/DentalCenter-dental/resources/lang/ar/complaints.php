<?php

return [
    'singular' => 'شكوى',
    'plural' => 'الشكاوى',
    'complaint_list' => 'قائمة الشكاوى',
    'add_complaint' => 'إضافة شكوى',
    'no_complaints' => 'لا توجد شكاوى',
    'print' => 'طباعة',

    'fields' => [
        'id' => 'رقم الشكوى',
        'name' => 'الاسم',
        'email' => 'البريد الإلكتروني',
        'phone' => 'رقم الهاتف',
        'type' => 'نوع الشكوى',
        'subject' => 'الموضوع',
        'message' => 'محتوى الشكوى',
        'status' => 'الحالة',
        'created_at' => 'تاريخ الإنشاء',
        'updated_at' => 'تاريخ التحديث',
        'action' => 'العمليات',
    ],

    'types' => [
        'beneficiary' => 'مستفيد',
        'donor' => 'متبرع',
        'visitor' => 'زائر',
    ],

    'statuses' => [
        'open' => 'مفتوحة',
        'in_progress' => 'قيد المعالجة',
        'resolved' => 'تم الحل',
    ],
];
