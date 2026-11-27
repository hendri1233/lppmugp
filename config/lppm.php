<?php

return [
    // Saklar global email notifikasi (selain pengaturan di menu Pengaturan)
    'email_aktif' => env('LPPM_EMAIL_AKTIF', true),

    // Batas ukuran unggahan proposal (kilobyte)
    'maks_unggah_kb' => 5120,

    // Pilihan jumlah baris per halaman
    'per_halaman' => [10, 25, 50],
];
