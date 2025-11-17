<?php

namespace App\Filament\Resources\Posts\Tables;

use App\Models\Status;
use App\Models\Type;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use SebastianBergmann\CodeCoverage\Report\Html\Colors;

class PostsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(function ($query) {
                return $query
                    ->orderByRaw('published_at IS NOT NULL')
                    ->orderBy('created_at', 'desc');
            })
            ->columns([
                ImageColumn::make('image')
                    ->label(__('post.columns.image'))
                    ->square()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('postTranslation.title')
                    ->limit(20)
                    ->label(__('post.columns.title'))
                    ->searchable(),
                TextColumn::make('published_at')
                    ->label(__('post.columns.published_at'))
                    ->badge()
                    ->date('d M Y')
                    ->placeholder(__('post.placeholders.unpublished'))
                    ->sortable(),
                TextColumn::make('category.name')
                    ->label(__('post.columns.category'))
                    ->sortable(),
                TextColumn::make('type.name')
                    ->label(__('post.columns.type'))
                    ->badge()
                    ->color(fn($record) => match ($record->type->id) {
                        Type::NEWS => 'primary',
                        Type::ANNOUNCEMENT => 'success',
                        Type::WRITTEN_WORK => 'warning',
                        default => 'gray',
                    })
                    ->sortable(),
                TextColumn::make('status.name')
                    ->label(__('post.columns.status'))
                    ->badge()
                    ->color(fn($record) => match ($record->status->id) {
                        \App\Models\Status::PENDING => 'warning',
                        \App\Models\Status::APPROVED => 'info',
                        \App\Models\Status::PUBLISHED => 'success',
                        \App\Models\Status::ARCHIVED => 'gray',
                        default => 'primary',
                    })
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label(__('stamp.created_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label(__('stamp.updated_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('deleted_at')
                    ->label(__('stamp.deleted_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_by')
                    ->label(__('stamp.created_by'))
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_by')
                    ->label(__('stamp.updated_by'))
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('deleted_by')
                    ->label(__('stamp.deleted_by'))
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TrashedFilter::make(),
                SelectFilter::make('status_id')
                    ->label(__('post.columns.status'))
                    ->relationship('status', 'name', fn($query) => $query->whereIn('id', [Status::APPROVED, Status::PUBLISHED, Status::ARCHIVED, Status::PENDING])),
                SelectFilter::make('type_id')
                    ->label(__('post.columns.type'))
                    ->relationship('type', app()->getLocale() === 'id' ? 'name' : 'name_en'),
                SelectFilter::make('category_id')
                    ->label(__('post.columns.category'))
                    ->relationship('category', 'name'),
            ])
            ->recordActions([
                ActionGroup::make([
                    Action::make('publish')
                        ->label(__('post.actions.publish'))
                        ->color('success')
                        ->icon('heroicon-o-check-circle')
                        ->hidden(fn($record) => $record->status_id === \App\Models\Status::PUBLISHED)
                        ->action(function ($record) {
                            $record->status_id = \App\Models\Status::PUBLISHED;
                            $record->published_at = now();
                            $record->save();

                            if ($record->written) {
                                $record->written->status_id = Status::PUBLISHED;
                                $record->written->published_at = now();
                                $record->written->save();

                                \Filament\Notifications\Notification::make()
                                    ->title(__('post.notifications.published_title'))
                                    ->body(__('post.notifications.published_body'))
                                    ->success()
                                    ->sendToDatabase(User::where('id', $record->written->user_id)->first());
                            }

                            \Filament\Notifications\Notification::make()
                                ->title(__('post.notifications.published_title'))
                                ->body(__('post.notifications.published_body'))
                                ->success()
                                ->send();
                        })
                        ->visible(auth()->user()->can('publish_posts')),
                    Action::make('archive')
                        ->label(__('post.actions.archive'))
                        ->color('warning')
                        ->icon('heroicon-o-archive-box-x-mark')
                        ->hidden(fn($record) => $record->status_id === \App\Models\Status::ARCHIVED)
                        ->action(function ($record) {
                            $record->status_id = \App\Models\Status::ARCHIVED;
                            $record->save();
                        })
                        ->visible(auth()->user()->can('archive_posts')),
                    ViewAction::make(),
                    EditAction::make(),
                    DeleteAction::make(),
                ])
                    ->color('gray')
                    ->icon('heroicon-o-ellipsis-vertical')
                    ->button()
                    ->label(__('post.buttons.action')),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
