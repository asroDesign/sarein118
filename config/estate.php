<?php

return [
    'sms_key' => env('ESTATE_KAVENEGAR_KEY'),
    'sender' => env('ESTATE_SMS_SENDER'),
    'confirmation' => env('ESTATE_SMS_CONFIRMATION', 'بازدید ملک :listing برای :time تأیید شد.'),
    'reminder' => env('ESTATE_SMS_REMINDER', 'یادآوری بازدید ملک :listing در :time'),
];
