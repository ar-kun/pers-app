<?php

namespace App\Filament\Resources\Posts\Pages;

use App\Filament\Resources\Posts\PostResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewPost extends ViewRecord
{
    protected static string $resource = PostResource::class;

    protected function getHeaderActions(): array
    {
        return [
            \App\Filament\Resources\Posts\Actions\PublicationActions::publish(),
            \App\Filament\Resources\Posts\Actions\PublicationActions::archive(),
            \App\Filament\Resources\Posts\Actions\PublicationActions::repair(),
            EditAction::make()
                ->icon('heroicon-o-pencil-square'),
        ];
    }
}
