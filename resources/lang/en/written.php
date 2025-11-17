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
    ],
    'columns' => [
        'author' => 'Author',
        'title' => 'Title',
        'published_at' => 'Published At',
        'status' => 'Status',
        'content' => 'Content',
        'image' => 'Image',
        'note' => 'Note',
        'note_placeholder' => 'Enter note for the author here...',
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
