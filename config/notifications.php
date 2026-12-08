<?php

/*
| Data contoh yang TIDAK boleh menerima email / WhatsApp sungguhan.
| Alamat akun demo @gmail.com bisa saja milik orang lain.
| Penyaring ini tidak berlaku selama pengiriman masih mode log.
*/

return [
    'dummy_domains' => ['example.com', 'example.net', 'example.org', 'test', 'local', 'invalid', 'localhost'],

    'dummy_emails' => [
        'superadmin@gmail.com', 'manager@gmail.com', 'owner@gmail.com', 'mekanik1@gmail.com', 'mekanik2@gmail.com',
        'sales@gmail.com', 'kasir@gmail.com', 'inventory@gmail.com', 'customer1@gmail.com', 'customer2@gmail.com',
        'customer3@gmail.com', 'customer4@gmail.com', 'customer5@gmail.com',
    ],

    // Awalan nomor yang dipakai seeder demo, dan nomor contoh di formulir
    'dummy_phone_prefixes' => ['0812100000', '0812900000', '081234567890'],
];
