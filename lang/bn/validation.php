<?php

// Bengali subset of the validation messages used by public-facing forms.
// Admin forms are English-only; any key missing here falls back to English.
return [
    'array' => ':attribute অবশ্যই একটি তালিকা হতে হবে।',
    'boolean' => ':attribute অবশ্যই হ্যাঁ বা না হতে হবে।',
    'date' => ':attribute একটি বৈধ তারিখ নয়।',
    'email' => 'একটি বৈধ :attribute ঠিকানা লিখুন।',
    'file' => ':attribute অবশ্যই একটি ফাইল হতে হবে।',
    'image' => ':attribute অবশ্যই একটি ছবি হতে হবে।',
    'in' => 'নির্বাচিত :attribute সঠিক নয়।',
    'integer' => ':attribute অবশ্যই একটি পূর্ণসংখ্যা হতে হবে।',
    'max' => [
        'array' => ':attribute-এ :maxটির বেশি আইটেম থাকতে পারবে না।',
        'file' => ':attribute :max কিলোবাইটের বেশি হতে পারবে না।',
        'numeric' => ':attribute :max-এর বেশি হতে পারবে না।',
        'string' => ':attribute :maxটি অক্ষরের বেশি হতে পারবে না।',
    ],
    'min' => [
        'array' => ':attribute-এ অন্তত :minটি আইটেম থাকতে হবে।',
        'file' => ':attribute অন্তত :min কিলোবাইট হতে হবে।',
        'numeric' => ':attribute অন্তত :min হতে হবে।',
        'string' => ':attribute অন্তত :minটি অক্ষরের হতে হবে।',
    ],
    'numeric' => ':attribute অবশ্যই একটি সংখ্যা হতে হবে।',
    'regex' => ':attribute-এর ফরম্যাট সঠিক নয়।',
    'required' => ':attribute আবশ্যক।',
    'string' => ':attribute অবশ্যই লেখা হতে হবে।',
    'url' => ':attribute একটি বৈধ লিংক হতে হবে।',
    'uploaded' => ':attribute আপলোড করা যায়নি।',
    'attributes' => [
        'image' => 'ছবি',
    ],
];
