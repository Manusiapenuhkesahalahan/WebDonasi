<?php

return [
    /*
    | Kunci API Midtrans (Settings > Access Keys di dashboard Midtrans).
    | Isi di file .env. Pembayaran otomatis aktif hanya jika kedua kunci terisi.
    */
    'server_key'    => env('MIDTRANS_SERVER_KEY'),
    'client_key'    => env('MIDTRANS_CLIENT_KEY'),
    'signature_key'    => env('MIDTRANS_SIGNATURE_KEY'),
    'is_production' => filter_var(env('MIDTRANS_IS_PRODUCTION', false), FILTER_VALIDATE_BOOLEAN),
    'notification_url' => env('MIDTRANS_NOTIFICATION_URL'),

    // Alamat snap.js (Sandbox untuk uji coba, Production untuk transaksi sungguhan)
    'snap_js' => filter_var(env('MIDTRANS_IS_PRODUCTION', false), FILTER_VALIDATE_BOOLEAN)
        ? 'https://app.midtrans.com/snap/snap.js'
        : 'https://app.sandbox.midtrans.com/snap/snap.js',
];
