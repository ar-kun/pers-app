<?php

namespace App\Filament\Resources\Writtens\Tables;

use App\Models\Written;
use App\Support\WrittenActions;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class WrittensTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')
                    ->label(__('written.columns.author'))
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('title')
                    ->label(__('written.columns.title'))
                    ->limit(20)
                    ->searchable(),
                TextColumn::make('published_at')
                    ->label(__('written.columns.published_at'))
                    ->badge()
                    ->color(fn ($record) => $record->published_at ? 'success' : 'gray')
                    ->date()
                    ->placeholder(__('post.placeholders.unpublished'))
                    ->sortable(),
                TextColumn::make('status.name')
                    ->label(__('written.columns.status'))
                    ->badge()
                    ->color(fn ($record) => match ($record->status->id) {
                        \App\Models\Status::DRAFT => 'gray',
                        \App\Models\Status::PENDING => 'warning',
                        \App\Models\Status::REVISION_NEEDED => 'danger',
                        \App\Models\Status::APPROVED => 'info',
                        \App\Models\Status::PUBLISHED => 'success',
                        \App\Models\Status::REJECTED => 'danger',
                        \App\Models\Status::ARCHIVED => 'gray',
                        default => 'primary',
                    })
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label(__('stamp.created_at'))
                    ->since()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label(__('stamp.updated_at'))
                    ->visible(fn () => auth()->user()?->hasRole('super_admin'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('deleted_at')
                    ->label(__('stamp.deleted_at'))
                    ->visible(fn () => auth()->user()?->hasRole('super_admin'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TrashedFilter::make()->visible(fn (): bool => Gate::allows('restoreAny', Written::class)),
            ])
            ->recordActions([
                Action::make('download_featured_image')
                    ->label(__('written.actions.download_image'))
                    ->icon('heroicon-o-arrow-down-tray')
                    ->action(function ($record) {
                        Gate::authorize('view', $record);
                        $path = Storage::disk('public')->path($record->featured_image);

                        return response()->download($path);
                    })
                    ->color('success')
                    ->authorize(fn (Written $record): bool => Gate::allows('view', $record))
                    ->visible(fn ($record) => ! empty($record->featured_image)),
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->authorizeIndividualRecords()
                        ->using(function (DeleteBulkAction $action, $records): void {
                            foreach ($records as $record) {
                                try {
                                    app(WrittenActions::class)->delete(auth()->user(), $record) || $action->reportBulkProcessingFailure();
                                } catch (AuthorizationException|ModelNotFoundException) {
                                    $action->reportBulkProcessingFailure();
                                }
                            }
                        }),
                    RestoreBulkAction::make()->authorizeIndividualRecords()
                        ->using(function (RestoreBulkAction $action, $records): void {
                            foreach ($records as $record) {
                                try {
                                    app(WrittenActions::class)->restore(auth()->user(), $record) || $action->reportBulkProcessingFailure();
                                } catch (AuthorizationException|ModelNotFoundException) {
                                    $action->reportBulkProcessingFailure();
                                }
                            }
                        }),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
