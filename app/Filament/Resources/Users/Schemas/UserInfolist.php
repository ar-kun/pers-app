<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UserInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->schema([
                        TextEntry::make('name')
                            ->label(__('user.columns.name')),
                        TextEntry::make('email')
                            ->label(__('user.columns.email')),
                        TextEntry::make('email_verified_at')
                            ->label(__('user.columns.email_verified_at'))
                            ->dateTime()
                            ->placeholder('-'),
                        TextEntry::make('created_at')
                            ->label(__('stamp.created_at'))
                            ->dateTime()
                            ->placeholder('-'),
                        TextEntry::make('updated_at')
                            ->label(__('stamp.updated_at'))
                            ->dateTime()
                            ->placeholder('-'),
                    ])->columns(2)->columnSpanFull(),
            ]);
    }
}
