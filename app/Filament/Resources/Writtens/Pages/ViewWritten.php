<?php

namespace App\Filament\Resources\Writtens\Pages;

use App\Filament\Resources\Writtens\WrittenResource;
use App\Models\Status;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewWritten extends ViewRecord
{
    protected static string $resource = WrittenResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('submit')
                ->label(__('written.actions.submit_for_review'))
                ->icon('heroicon-o-rocket-launch')
                ->visible(fn($record) => in_array($record->status_id, [Status::DRAFT, Status::REVISION_NEEDED])),
            EditAction::make()
                ->icon('heroicon-o-pencil-square')
                ->color('warning')
                ->visible(fn($record) => in_array($record->status_id, [Status::DRAFT, Status::REVISION_NEEDED])),
            DeleteAction::make()
                ->icon('heroicon-o-trash')
                ->requiresConfirmation()
                ->visible(fn($record) => in_array($record->status_id, [Status::DRAFT, Status::REVISION_NEEDED])),
        ];
    }

    public function getHeading(): string
    {
        return __('written.name.view');
    }
}
