<?php

namespace App\Filament\Resources\Users\RelationManagers;

use App\Support\UserLifecycle;
use Filament\Actions\AttachAction;
use Filament\Actions\DetachAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Spatie\Permission\Models\Role;

class RolesRelationManager extends RelationManager
{
    protected static string $relationship = 'roles';

    public function table(Table $table): Table
    {
        return $table->recordTitleAttribute('name')
            ->columns([TextColumn::make('name')->label(__('filament-shield::filament-shield.field.name'))->searchable()])
            ->headerActions([
                AttachAction::make()->attachAnother(false)
                    ->authorize(fn (): bool => auth()->user()->isActive() && auth()->user()->hasRole('super_admin') && ! $this->getOwnerRecord()->trashed())
                    ->recordSelectOptionsQuery(fn ($query) => $query->where('guard_name', 'web'))
                    ->action(function (array $data): void {
                        $role = Role::findOrFail($data['recordId']);
                        app(UserLifecycle::class)->attach(auth()->user(), $this->getOwnerRecord(), $role);
                    }),
            ])
            ->recordActions([
                DetachAction::make()
                    ->authorize(fn (Role $record): bool => auth()->user()->can('assignRole', [$this->getOwnerRecord(), $record]))
                    ->action(fn (Role $record) => app(UserLifecycle::class)->detach(auth()->user(), $this->getOwnerRecord(), $record)),
            ]);
    }
}
