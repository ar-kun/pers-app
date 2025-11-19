<?php

return [
    'name' => [
        'singular' => 'Written',
        'plural' => 'Writtens',
        'navigation' => 'Manage Writtens',
        'view' => 'View Written',
    ],
    'sections' => [
        'info' => 'Written Information',
        'info_description' => 'While your Written is in DRAFT status, you can edit or delete it. Once you submit the Written for review, its status will change to PENDING, and you will not be able to make further changes until the review process is complete.',
        'note_from_admin_reviewer' => 'Note from Admin Reviewer',
        'author_information' => 'Author Information',
        'social_media_profiles' => 'Social Media Accounts',
    ],
    'columns' => [
        'author' => 'Author',
        'title' => 'Title',
        'published_at' => 'Published At',
        'status' => 'Status',
        'content' => 'Content',
        'image' => 'Author\'s personal photo',
        'note' => 'Note',
        'note_placeholder' => 'Enter note for the author here...',
        'author_information' => [
            'author_name' => 'Author Name',
            'author_name_placeholder' => 'Enter author name',
            'pseudonym' => 'Pseudonym / Pen Name',
            'pseudonym_placeholder' => 'Enter pseudonym or pen name',
            'institution' => 'Institution / School of Origin / Study Program',
            'institution_placeholder' => 'Enter institution',
            'instagram_author' => 'Instagram Author',
            'instagram_author_placeholder' => 'Enter Instagram author',
            'twitter_author' => 'Twitter Author',
            'twitter_author_placeholder' => 'Enter Twitter author',
            'linkedin_author' => 'LinkedIn Author',
            'linkedin_author_placeholder' => 'Enter LinkedIn author',
            'name_or_pseudonym' => 'Use Real Name or Pen Name ?',
            'Name' => 'Full Name',
            'Pseudonym' => 'Pseudonym / Pen Name',
            'social_media_helpertext' => 'e.g.: https://instagram.com/username',
        ]
    ],
    'tabs' => [
        'your_writtens' => 'Your Writtens',
        'admin_submitted_writtens' => 'Admin Submitted Writtens',
        'writtens_submission' => 'Writtens Submission',
    ],
    'actions' => [
        'submit_for_review' => 'Submit Written for Review',
        'approve' => 'Approve Written',
        'reject' => 'Reject / Request Revision Written',
        'add_another_language' => 'Add Another Language',
        'download_image' => 'Download Image',
    ],
    'options' => [
        'no' => 'No, Do not add',
        'yes' => 'Yes, Add',
    ],
    'notifications' => [
        'approved_title' => 'Written Approved',
        'approved_body' => 'The Written has been successfully approved and will be published as a Post shortly. If you have any questions or the Written is not published soon, please contact our team.',
        'rejected_title' => 'Written Rejected',
        'rejected_body' => 'The Written has been rejected or requires revisions. Please check the notes from the reviewer and make the necessary improvements.',
    ],
];
