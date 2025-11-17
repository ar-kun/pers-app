<?php

return [
    'name' => [
        'singular' => 'Karya Tulis',
        'plural' => 'Karya Tulis',
        'navigation' => 'Kelola Karya Tulis',
        'view' => 'Lihat Karya Tulis',
    ],
    'sections' => [
        'info' => 'Informasi Karya Tulis',
        'info_description' => 'Selama Karya Tulis Anda berstatus DRAFT, anda dapat mengedit atau menghapusnya. Setelah Anda mengirimkan Karya Tulis untuk ditinjau, statusnya akan berubah menjadi PENDING, dan Anda tidak akan dapat melakukan perubahan lebih lanjut hingga proses peninjauan selesai.',
        'note_from_admin_reviewer' => 'Catatan dari Peninjau Admin',
    ],
    'columns' => [
        'author' => 'Penulis',
        'title' => 'Judul',
        'published_at' => 'Diterbitkan Pada',
        'status' => 'Status',
        'content' => 'Konten',
        'image' => 'Gambar',
        'note' => 'Catatan',
        'note_placeholder' => 'Masukkan catatan untuk penulis disini...',
    ],
    'tabs' => [
        'your_writtens' => 'Karya Tulis Anda',
        'admin_submitted_writtens' => 'Karya Tulis yang Dikirim Admin',
        'writtens_submission' => 'Pengajuan Karya Tulis',
    ],
    'actions' => [
        'submit_for_review' => 'Kirim tulisan untuk ditinjau',
        'approve' => 'Setujui Karya Tulis',
        'reject' => 'Tolak / Minta Revisi Karya Tulis',
        'add_another_language' => 'Tambahkan Bahasa Lain',
    ],
    'options' => [
        'no' => 'Tidak, Jangan tambah',
        'yes' => 'Ya, Tambahkan',
    ],
    'notifications' => [
        'approved_title' => 'Karya Tulis Disetujui',
        'approved_body' => 'Karya Tulis telah berhasil disetujui dan akan dipublikasikan sebagai Postingan segera. Jika ada pertanyaan atau Karya Tulis tidak kunjung dipublikasikan, silakan hubungi tim kami.',
        'rejected_title' => 'Karya Tulis Ditolak',
        'rejected_body' => 'Karya Tulis telah ditolak atau memerlukan revisi. Silakan periksa catatan dari peninjau dan lakukan perbaikan yang diperlukan.',
    ],
];
