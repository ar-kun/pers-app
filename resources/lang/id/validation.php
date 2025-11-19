<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines contain the default error messages used by
    | the validator class. Some of these rules have multiple versions such
    | as the size rules. Feel free to tweak each of these messages here.
    |
    */

    'required' => ':attribute wajib diisi.',
    'image' => ':attribute harus berupa gambar.',
    'max' => [
        'array' => 'Postingan maksimal hanya bisa :max item :attribute.',
        'file' => ':attribute tidak boleh lebih dari :max kilobytes.',
    ],
    'min' => [
        'array' => 'Postingan minimal harus ada :min item :attribute.',
    ],

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Attributes
    |--------------------------------------------------------------------------
    |
    | The following language lines are used to swap our attribute placeholder
    | with something more reader friendly such as "E-Mail Address" instead
    | of "email". This simply helps us make our message more expressive.
    |
    */

    'attributes' => [
        'content' => 'Konten postingan',
        'language_id' => 'Bahasa',
        'title' => 'Judul',
        'category_id' => 'Kategori',
        'type_id' => 'Tipe postingan',
        'image' => 'Poster',
        'postTranslations' => 'Terjemahan',
    ],
];
