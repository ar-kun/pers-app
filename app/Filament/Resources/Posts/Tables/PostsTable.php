<?php

namespace App\Filament\Resources\Posts\Tables;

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
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('postTranslation.title')
                    ->limit(20)
                    ->label(__('title'))
                    ->searchable(),
                TextColumn::make('published_at')
                    ->date('d M Y')
                    ->sortable(),
                TextColumn::make('category.name')
                    ->sortable(),
                TextColumn::make('type.name')
                    ->sortable(),
                TextColumn::make('status.name')
                    ->badge()
                    ->color(fn($record) => match ($record->status->id) {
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
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('deleted_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_by')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_by')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('deleted_by')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TrashedFilter::make(),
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
                            $record->save();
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
                    ->label(__('aksi')),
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
