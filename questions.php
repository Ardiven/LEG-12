<?php
// Daftar soal. Dipakai oleh index.php (tampilan) dan submit.php (validasi).
// type   : 'mc' = pilihan ganda, 'short' = isian singkat (kolom jawab berbentuk gulungan scroll)
// correct: kunci jawaban untuk 'mc' (opsional, hanya disimpan ke database, tidak ditampilkan ke peserta)
return [
    1 => [
        'type' => 'mc',
        'text' => 'Apa tanda navigasi utama yang harus diikuti ketika badai mengaburkan pandangan?',
        'options' => [
            'a' => 'Cahaya jarum di tebing karang',
            'b' => 'North Star (Bintang Utara Sejati)',
            'c' => 'Kilauan kapal lain di kejauhan',
            'd' => 'Arus pusaran laut',
        ],
        'correct' => 'b',
    ],
    2 => [
        'type' => 'short',
        'text' => 'Siapa yang memedomani kapal kuning menuju bintang sejati?',
        'placeholder' => 'Ketik jawabanmu di sini...',
    ],
    3 => [
        'type' => 'mc',
        'text' => 'Mengapa kapal-kapal lain tersesat dan berbelok ke arah pusaran laut?',
        'options' => [
            'a' => 'Karena mengikuti petunjuk peta',
            'b' => 'Tergiur kilau palsu, layar HP, dan medali emas',
            'c' => 'Terbawa angin buritan',
            'd' => 'Kehabisan bahan bakar',
        ],
        'correct' => 'b',
    ],
    4 => [
        'type' => 'short',
        'text' => 'Bahaya apa yang menyamar dengan warna-warni menarik di tepi karang?',
        'placeholder' => 'Tuliskan jawabanmu di sini...',
    ],
    5 => [
        'type' => 'mc',
        'text' => 'Ke mana arah akhir yang dituju oleh pelayaran True East?',
        'options' => [
            'a' => 'Pusat Pusaran Laut',
            'b' => 'Pulau Fatamorgana',
            'c' => 'Cahaya North Star (True East)',
            'd' => 'Kembali ke Pelabuhan Asal',
        ],
        'correct' => 'c',
    ],
];
