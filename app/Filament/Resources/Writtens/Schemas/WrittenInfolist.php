<?php

namespace App\Filament\Resources\Writtens\Schemas;

use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class WrittenInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                \App\Support\EditorialHistory::section(),
                Section::make(__('written.sections.note_from_admin_reviewer'))
                    ->schema([
                        TextEntry::make('note')
                            ->hiddenLabel(),
                    ])->visible(fn ($record) => ! empty($record->note))->columns(1)->columnSpanFull(),
                Section::make(__('written.sections.author_information'))
                    ->schema([
                        TextEntry::make('author_name')
                            ->label(__('written.columns.author_information.author_name'))
                            ->visible(fn ($record) => ! empty($record->author_name))
                            ->columnSpan(2),
                        TextEntry::make('pseudonym')
                            ->label(__('written.columns.author_information.pseudonym'))
                            ->visible(fn ($record) => ! empty($record->pseudonym))
                            ->columnSpan(2),
                        TextEntry::make('institution')
                            ->label(__('written.columns.author_information.institution')),
                        TextEntry::make('instagram_author')
                            ->label(__('written.columns.author_information.instagram_author'))
                            ->badge()
                            ->url(fn ($record) => $record->instagram_author)
                            ->openUrlInNewTab(),
                        TextEntry::make('twitter_author')
                            ->label(__('written.columns.author_information.twitter_author'))
                            ->badge()
                            ->url(fn ($record) => $record->twitter_author)
                            ->openUrlInNewTab(),
                        TextEntry::make('linkedin_author')
                            ->label(__('written.columns.author_information.linkedin_author'))
                            ->badge()
                            ->url(fn ($record) => $record->linkedin_author)
                            ->openUrlInNewTab(),
                    ])->columns(3)->columnSpanFull(),
                Section::make(__('written.sections.info'))
                    ->description(__('written.sections.info_description'))
                    ->schema([
                        TextEntry::make('created_at')
                            ->label(__('stamp.created_at'))
                            ->since(),
                        TextEntry::make('status.name')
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
                            ->label(__('Status')),
                        TextEntry::make('title')
                            ->label(__('written.columns.title'))
                            ->columnSpanFull(),
                        TextEntry::make('content')
                            ->label(__('written.columns.content'))
                            ->html()
                            ->prose()
                            ->columnSpanFull(),
                        ImageEntry::make('featured_image')
                            ->disk(\App\Support\MediaStorage::WRITTEN_DISK)
                            ->visibility('private')
                            ->label(__('written.columns.image'))
                            ->columnSpanFull(),
                    ])->columns(2)->columnSpanFull(),
            ]);
    }
}
