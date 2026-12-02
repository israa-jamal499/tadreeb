<?php

return [
    'required' => 'حقل :attribute مطلوب.',
    'required_if' => 'حقل :attribute مطلوب عند اختيار التوصيل.',
    'string' => 'حقل :attribute يجب أن يكون نصًا.',
    'email' => 'يرجى إدخال بريد إلكتروني صحيح.',
    'integer' => 'حقل :attribute يجب أن يكون رقمًا صحيحًا.',
    'numeric' => 'حقل :attribute يجب أن يكون رقمًا.',
    'date' => 'حقل :attribute ليس تاريخًا صحيحًا.',
    'date_format' => 'حقل :attribute لا يطابق الصيغة :format.',
    'after_or_equal' => 'حقل :attribute يجب أن يكون اليوم أو بعده.',
    'in' => 'القيمة المختارة في :attribute غير صحيحة.',
    'exists' => 'القيمة المختارة في :attribute غير موجودة.',
    'regex' => 'صيغة :attribute غير صحيحة.',
    'image' => 'حقل :attribute يجب أن يكون صورة.',
    'mimes' => 'حقل :attribute يجب أن يكون من نوع: :values.',
    'between' => ['numeric' => 'حقل :attribute يجب أن يكون بين :min و :max.'],
    'min' => [
        'numeric' => 'حقل :attribute يجب ألا يقل عن :min.',
        'string' => 'حقل :attribute يجب ألا يقل عن :min أحرف.',
        'file' => 'حجم :attribute يجب ألا يقل عن :min كيلوبايت.',
    ],
    'max' => [
        'numeric' => 'حقل :attribute يجب ألا يزيد عن :max.',
        'string' => 'حقل :attribute يجب ألا يزيد عن :max حرفًا.',
        'file' => 'حجم :attribute يجب ألا يزيد عن :max كيلوبايت.',
    ],
    'attributes' => [
        'name' => 'الاسم',
        'email' => 'البريد الإلكتروني',
        'password' => 'كلمة المرور',
        'description' => 'الوصف',
        'sort_order' => 'الترتيب',
        'icon' => 'الأيقونة',
        'status' => 'الحالة',
        'notes' => 'الملاحظات',
    ],
];
