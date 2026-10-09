<?php

namespace App\Filament\Resources\Posts\Actions;

use App\Models\Post;
use App\Models\Status;
use App\Support\EditorialWorkflow;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Gate;

final class PublicationActions
{
    public static function publish(): Action
    {
        return Action::make('publish')
            ->label(__('post.actions.publish'))->color('success')->icon('heroicon-o-check-circle')
            ->authorize(fn (Post $record): bool => Gate::allows('publish', $record))
            ->visible(fn (Post $record): bool => in_array($record->status_id, [Status::PENDING, Status::APPROVED], true))
            ->requiresConfirmation()
            ->action(function (Post $record): void {
                app(EditorialWorkflow::class)->publish(auth()->user(), $record);
                $record->refresh();
                Notification::make()->title(__('post.notifications.published_title'))->success()->send();
            });
    }

    public static function archive(): Action
    {
        return Action::make('archive')
            ->label(__('post.actions.archive'))->color('warning')->icon('heroicon-o-archive-box-x-mark')
            ->authorize(fn (Post $record): bool => Gate::allows('archive', $record))
            ->visible(fn (Post $record): bool => $record->status_id === Status::PUBLISHED)
            ->requiresConfirmation()
            ->action(function (Post $record): void {
                app(EditorialWorkflow::class)->archive(auth()->user(), $record);
                $record->refresh();
                Notification::make()->title(__('post.actions.archive'))->success()->send();
            });
    }

    public static function repair(): Action
    {
        return Action::make('repairPublicationDate')
            ->label(__('editorial.repair'))->color('warning')->icon('heroicon-o-wrench-screwdriver')
            ->authorize(fn (Post $record): bool => Gate::allows('repairPublicationDate', $record))
            ->visible(fn (Post $record): bool => $record->status_id === Status::PUBLISHED && ! $record->published_at)
            ->requiresConfirmation()->modalDescription(__('editorial.repair_description'))
            ->schema([
                DatePicker::make('published_at')->label(__('post.columns.published_at'))
                    ->default(fn () => now(config('app.timezone'))->toDateString())
                    ->maxDate(fn () => now(config('app.timezone'))->toDateString())->required(),
                Textarea::make('note')->label(__('editorial.note'))->required()->maxLength(5000),
            ])
            ->action(function (Post $record, array $data): void {
                app(EditorialWorkflow::class)->repairPublicationDate(auth()->user(), $record, $data);
                $record->refresh();
                Notification::make()->title(__('editorial.repair'))->success()->send();
            });
    }
}
