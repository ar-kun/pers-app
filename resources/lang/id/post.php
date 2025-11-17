<?php

return [
    'name' => [
        'singular' => 'Postingan',
        'plural' => 'Postingan',
        'navigation' => 'Kelola Postingan',
    ],
    'sections' => [
        'post_translations' => 'Terjemahan Postingan',
        'post_translations_description' => 'Satu bagian ini hanya untuk satu bahasa. Jika postingan memiliki lebih dari satu bahasa, silahkan klik tombol "Tambah Bahasa" di bawah.',
        'info' => 'Informasi Postingan',
    ],
    'columns' => [
        'title' => 'Judul',
        'language' => 'Bahasa',
        'category' => 'Kategori',
        'type' => 'Tipe',
        'status' => 'Status',
        'published_at' => 'Diterbitkan Pada',
        'image' => 'Poster',
    ],
    'fields' => [
        'language' => 'Bahasa',
        'title' => 'Judul',
        'title_placeholder' => 'Masukkan judul...',
        'content' => 'Konten',
        'content_placeholder' => 'Masukkan konten postingan di sini...',
        'content_help' => 'Silahkan gunakan toolbar di bawah untuk mengatur konten postingan.',
        'category' => 'Kategori',
        'type' => 'Tipe',
        'image' => 'Poster',
    ],
    'buttons' => [
        'add_language' => 'Tambah Bahasa',
        'action' => 'Aksi',
    ],
    'actions' => [
        'publish' => 'Terbitkan',
        'archive' => 'Arsipkan',
    ],
    'tabs' => [
        'all' => 'Semua',
        'published' => 'Diterbitkan',
        'archived' => 'Diarsipkan',
    ],
    'placeholders' => [
        'unpublished' => 'Belum diterbitkan',
    ],
    'relations' => [
        'post_translations' => 'Terjemahan Postingan',
        'language' => 'Bahasa',
        'content' => 'Konten',
    ],
    'notifications' => [
        'published_title' => 'Karya Tulis Diterbitkan',
        'published_body' => 'Karya tulis telah diterbitkan oleh admin. Anda dapat melihatnya di daftar postingan.',
    ],
];
