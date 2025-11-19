<?php

return [
    'name' => [
        'singular' => 'Post',
        'plural' => 'Posts',
        'navigation' => 'Manage Posts',
    ],
    'sections' => [
        'post_translations' => 'Post Translations',
        'post_translations_description' => 'This section is for one language only. If the post has more than one language, please click the "Add Language" button below.',
        'info' => 'Post Information',
    ],
    'columns' => [
        'title' => 'Title',
        'language' => 'Language',
        'category' => 'Category',
        'type' => 'Type',
        'status' => 'Status',
        'published_at' => 'Published At',
        'image' => 'Poster',
    ],
    'fields' => [
        'language' => 'Language',
        'title' => 'Title',
        'title_placeholder' => 'Enter title...',
        'content' => 'Content',
        'content_placeholder' => 'Enter post content here...',
        'content_help' => 'Please use the toolbar below to format the post content.',
        'category' => 'Category',
        'type' => 'Type',
        'image' => 'Poster',
    ],
    'buttons' => [
        'add_language' => 'Add Language',
        'action' => 'Action',
    ],
    'actions' => [
        'publish' => 'Publish',
        'archive' => 'Archive',
    ],
    'tabs' => [
        'all' => 'All',
        'published' => 'Published',
        'archived' => 'Archived',
    ],
    'placeholders' => [
        'unpublished' => 'Unpublished',
    ],
    'relations' => [
        'post_translations' => 'Post Translations',
        'language' => 'Language',
        'content' => 'Content',
    ],
    'notifications' => [
        'published_title' => 'Written Published',
        'published_body' => 'The written has been published by the admin. You can view it in the posts list.',
    ],
];
