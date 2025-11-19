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

    'required' => ':attribute is required.',
    'image' => ':attribute must be an image.',
    'max' => [
        'array' => 'Posts may not have more than :max items of :attribute.',
        'file' => ':attribute must not be greater than :max kilobytes.',
    ],
    'min' => [
        'array' => 'Posts must contain at least :min items of :attribute.',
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
        'content' => 'Post content',
        'language_id' => 'Language',
        'title' => 'Title',
        'category_id' => 'Category',
        'type_id' => 'Post type',
        'image' => 'Poster',
        'postTranslations' => 'Translations',
    ],
];
