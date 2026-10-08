<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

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
                            ->required(),
                        TextInput::make('email')
                            ->label(__('user.field.email'))
                            ->email()
                            ->unique(ignoreRecord: true)
                            ->required(),
                        DateTimePicker::make('email_verified_at')
                            ->label(__('user.field.email_verified_at')),
                        TextInput::make('password')
                            ->label(__('user.field.password'))
                            ->password()
                            ->required(),
                    ])->columns(2)->columnSpanFull(),
            ]);
    }
}
