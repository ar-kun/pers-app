<?php

namespace App\Filament\Resources\Writtens\Pages;

use App\Filament\Resources\Writtens\WrittenResource;
use App\Models\Written;
use App\Support\WrittenActions;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;

class EditWritten extends EditRecord
{
    protected static string $resource = WrittenResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make()->using(fn (Written $record) => app(WrittenActions::class)->delete(auth()->user(), $record)),
        ];
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        return app(WrittenActions::class)->update(auth()->user(), $record, $data);
    }
}
