<?php

namespace App\Filament\Resources\Users\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use STS\FilamentImpersonate\Actions\Impersonate;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label(__('user.columns.name'))
                    ->searchable(),
                TextColumn::make('email')
                    ->label(__('user.columns.email'))
                    ->searchable(),
                TextColumn::make('email_verified_at')
                    ->label(__('user.columns.email_verified_at'))
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('roles_count')
                    ->label(__('filament-shield::filament-shield.column.roles'))
                    ->counts('roles')
                    ->badge()
                    ->color('primary'),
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
            ])
            ->filters([
                SelectFilter::make('roles')
                    ->label(__('filament-shield::filament-shield.column.roles'))
                    ->relationship('roles', 'name'),
                \Filament\Tables\Filters\TrashedFilter::make(),
            ])
            ->recordActions([
                Impersonate::make()
                    ->color('success')
                    ->redirectTo(route('filament.manage.pages.dashboard')),
                ViewAction::make(),
                EditAction::make(),
                \Filament\Actions\RestoreAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->authorizeIndividualRecords(),
                ]),
            ]);
    }
}
