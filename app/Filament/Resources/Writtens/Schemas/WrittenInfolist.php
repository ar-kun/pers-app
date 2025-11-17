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
                Section::make('Information')
                    ->description('Selama Karya Tulis Anda berstatus DRAFT, anda dapat mengedit atau menghapusnya. Setelah Anda mengirimkan Karya Tulis untuk ditinjau, statusnya akan berubah menjadi PENDING, dan Anda tidak akan dapat melakukan perubahan lebih lanjut hingga proses peninjauan selesai.')
                    ->schema([
                        TextEntry::make('created_at')
                            ->label(__('Dibuat pada'))
                            ->since(),
                        TextEntry::make('status.name')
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
                            ->label(__('Judul'))
                            ->columnSpanFull(),
                        TextEntry::make('content')
                            ->label(__('Konten'))
                            ->html()
                            ->columnSpanFull(),
                        ImageEntry::make('featured_image')
                            ->label(__('Gambar'))
                            ->columnSpanFull(),
                    ])->columns(2)->columnSpanFull(),
            ]);
    }
}
