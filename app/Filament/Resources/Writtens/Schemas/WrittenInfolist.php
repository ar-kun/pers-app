<?php

namespace App\Filament\Resources\Writtens\Schemas;

use App\Models\Written;
use Filament\Actions\Action;
use Filament\Forms\Components\RichEditor\RichContentRenderer;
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
                Section::make(__('written.sections.note_from_admin_reviewer'))
                    ->schema([
                        TextEntry::make('note')
                            ->hiddenLabel()
                            ->html(),
                    ])->visible(fn($record) => !empty($record->note))->columns(1)->columnSpanFull(),
                Section::make(__('written.sections.info'))
                    ->description(__('written.sections.info_description'))
                    ->schema([
                        TextEntry::make('created_at')
                            ->label(__('stamp.created_at'))
                            ->since(),
                        TextEntry::make('status.name')
                            ->label(__('written.columns.status'))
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
                            ->label(__('written.columns.image'))
                            ->columnSpanFull(),
                    ])->columns(2)->columnSpanFull(),
            ]);
    }
}
