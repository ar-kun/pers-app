<?php

namespace App\Support;

use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;

final class EditorialHistory
{
    public static function section(): Section
    {
        return Section::make(__('editorial.history'))->columnSpanFull()
            ->schema([
                RepeatableEntry::make('transitions')
                    ->hiddenLabel()
                    ->getStateUsing(fn ($record) => $record->transitions()->with(['fromStatus', 'toStatus', 'writtenFromStatus'])->get())
                    ->schema([
                        TextEntry::make('created_at')->label(__('stamp.created_at'))->dateTime(),
                        TextEntry::make('actor_name')->label(__('editorial.actor')),
                        TextEntry::make('action')->label(__('editorial.action'))
                            ->formatStateUsing(fn (string $state): string => __('editorial.actions.'.$state)),
                        TextEntry::make('fromStatus.name')->label(__('editorial.from')),
                        TextEntry::make('writtenFromStatus.name')->label(__('editorial.written_from')),
                        TextEntry::make('publication_date')->label(__('post.columns.published_at'))->date(),
                        TextEntry::make('toStatus.name')->label(__('editorial.to')),
                        TextEntry::make('note')->label(__('editorial.note'))->columnSpanFull(),
                    ])->columns(3),
            ]);
    }
}
