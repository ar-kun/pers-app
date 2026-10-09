<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rules\Password;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->schema([
                        TextInput::make('name')
                            ->label(__('user.field.name'))
                            ->maxLength(255)
                            ->required(),
                        TextInput::make('email')
                            ->label(__('user.field.email'))
                            ->email()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->required(),
                        DateTimePicker::make('email_verified_at')
                            ->label(__('user.field.email_verified_at'))
                            ->disabled()
                            ->dehydrated(false),
                        TextInput::make('password')
                            ->label(__('user.field.password'))
                            ->password()
                            ->maxLength(255)
                            ->rule(Password::default())
                            ->afterStateHydrated(fn (TextInput $component) => $component->state(null))
                            ->dehydrated(fn ($state): bool => filled($state))
                            ->required(fn (string $operation): bool => $operation === 'create'),
                    ])->columns(2)->columnSpanFull(),
            ]);
    }
}
