<?php

namespace App\Filament\Resources\Writtens\Pages;

use App\Filament\Resources\Writtens\WrittenResource;
use Filament\Resources\Pages\CreateRecord;

class CreateWritten extends CreateRecord
{
    protected static string $resource = WrittenResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['user_id'] = auth()->user()->id;
        $data['status_id'] = \App\Models\Status::DRAFT;

        return $data;
    }
}
