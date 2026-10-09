<?php

namespace App\Filament\Resources\Posts\Schemas;

use App\Models\Type;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PostInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                \App\Support\EditorialHistory::section(),
                Section::make(__('post.sections.info'))
                    ->schema([
                        TextEntry::make('created_at')
                            ->label(__('stamp.created_at'))
                            ->since(),
                        TextEntry::make('status.name')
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
                            ->label(__('post.columns.status')),
                        TextEntry::make('category.name')
                            ->label(__('post.columns.category')),
                        TextEntry::make('type.name')
                            ->label(__('post.columns.type'))
                            ->badge()
                            ->color(fn ($record) => match ($record->type->id) {
                                Type::NEWS => 'primary',
                                Type::ANNOUNCEMENT => 'success',
                                Type::WRITTEN_WORK => 'warning',
                                default => 'gray',
                            }),
                        ImageEntry::make('image')
                            ->disk(\App\Support\MediaStorage::PUBLIC_DISK)
                            ->label(__('post.columns.image'))
                            ->columnSpanFull(),
                    ])->columns(2)->columnSpanFull(),
            ]);
    }
}
