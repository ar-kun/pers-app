<?php

namespace App\Filament\Resources\Posts\Pages;

use App\Filament\Resources\Posts\PostResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePost extends CreateRecord
{
    protected static string $resource = PostResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (auth()->user()->can('publish_posts')) {
            $data['status_id'] = \App\Models\Status::PUBLISHED;
        } else {
            $data['status_id'] = \App\Models\Status::PENDING;
        }

        return $data;
    }
}
