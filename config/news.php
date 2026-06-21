<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Moderasi Komentar (jawaban Open Question PRD §17.3)
    |--------------------------------------------------------------------------
    | Alur: komentar masuk -> auto profanity filter.
    |   - Kena filter   => status 'spam' (tidak masuk antrian editor).
    |   - Lolos filter  => status 'pending' => WAJIB approve manual (no auto-approve).
    | Auto-moderasi adalah pre-screen, BUKAN pengganti review manusia.
    */
    'profanity_filter' => env('NEWS_PROFANITY_FILTER', true),

    // Rate limit submit komentar per IP (PRD §7).
    'comment_rate_limit' => [
        'max_attempts' => 3,
        'decay_seconds' => 60,
    ],

    /*
    | Daftar kata kasar (Bahasa Indonesia, contoh dasar). Tambah sesuai kebutuhan
    | client. Pencocokan case-insensitive & menangani spasi/karakter penyela
    | sederhana (mis. "a n j i n g", "b4bi").
    */
    // Catatan: hindari token sangat pendek (mis. "cok", "tai", "asu") karena
    // rawan false-positive ("cokelat", "pantai", "asuransi") setelah normalisasi.
    'profanity_words' => [
        'anjing', 'bangsat', 'bajingan', 'kontol', 'memek', 'ngentot',
        'taik', 'tolol', 'goblok', 'kampret', 'jancok', 'jancuk',
        'pepek', 'pantek', 'sundal', 'pelacur', 'lonte', 'bencong',
        'fuck', 'shit', 'bitch', 'asshole', 'bastard', 'motherfucker',
    ],
];
