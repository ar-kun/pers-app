<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use App\Support\UserAccountActions;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Facades\Filament;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Gate;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        return app(UserAccountActions::class)->update(Filament::auth()->user(), $record, $data);
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('verifyEmail')
                ->label(__('user.verify_email'))
                ->icon('heroicon-o-check-badge')
                ->requiresConfirmation()
                ->modalDescription(fn (): string => __('user.verify_email_confirmation', ['email' => $this->getRecord()->email]))
                ->authorize(fn (): bool => Gate::allows('verifyEmail', $this->getRecord()))
                ->visible(fn (): bool => ! $this->getRecord()->hasVerifiedEmail())
                ->action(function (): void {
                    app(UserAccountActions::class)->verifyEmail(Filament::auth()->user(), $this->getRecord());
                    $this->getRecord()->refresh();
                    $this->refreshFormData(['email_verified_at']);
                    Notification::make()->title(__('user.email_verified'))->success()->send();
                }),
            ViewAction::make()
                ->icon('heroicon-o-eye'),
            DeleteAction::make()
                ->icon('heroicon-o-trash'),
        ];
    }
}
