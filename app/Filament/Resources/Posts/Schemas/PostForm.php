<?php

namespace App\Filament\Resources\Posts\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Forms;
use Filament\Forms\Components\RichEditor;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Facades\Storage;
use Filament\Actions\Action;
use Filament\Forms\Components\RichEditor\TextColor;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()->schema([
                    Forms\Components\TextInput::make('slug')->live(),
                    Forms\Components\Repeater::make('postTranslations')->label('Konten Postingan')
                        ->relationship(modifyQueryUsing: fn(Builder $query) => $query->orderBy('id', 'asc'))
                        ->reorderableWithDragAndDrop(false)
                        ->default([
                            ['language_id' => 2],
                        ])
                        ->deleteAction(
                            fn(Action $action) => $action->requiresConfirmation(),
                        )
                        ->schema([
                            Forms\Components\Select::make('language_id')->label('Bahasa')
                                ->options([
                                    2 => 'Bahasa Indonesia',
                                    1 => 'English',
                                ])
                                ->native(false)
                                ->distinct()
                                ->disableOptionsWhenSelectedInSiblingRepeaterItems()
                                ->required(),
                            Forms\Components\TextInput::make('title')->label('Judul')
                                ->afterStateUpdated(function (string $state, Set $set, Get $get): void {
                                    if ($get('language_id') === 2) {
                                        $set('../../slug', \Illuminate\Support\Str::slug($state));
                                    }
                                })
                                ->live()
                                ->required(),
                            RichEditor::make('content')->label('Konten')
                                ->toolbarButtons([
                                    ['bold', 'italic', 'underline', 'strike', 'link', 'subscript', 'superscript', 'attachFiles', 'highlight', 'textColor', 'grid'],
                                    ['h1', 'h2', 'h3', 'blockquote', 'codeBlock'],
                                    ['bulletList', 'orderedList', 'alignStart', 'alignCenter', 'alignEnd'],
                                    ['table', 'tableAddColumnBefore', 'tableAddColumnAfter', 'tableDeleteColumn', 'tableAddRowBefore', 'tableAddRowAfter', 'tableDeleteRow', 'tableMergeCells', 'tableSplitCell', 'tableToggleHeaderRow', 'tableDelete'],
                                    ['horizontalRule', 'clearFormatting', 'undo', 'redo'],
                                ])
                                ->textColors([
                                    'brand' => TextColor::make('Brand', '#0ea5e9'),
                                    ...TextColor::getDefaults(),
                                ])
                                ->fileAttachmentsDisk('public')
                                ->fileAttachmentsDirectory('posts/images/' . date('Y/m'))
                                ->fileAttachmentsVisibility('public')
                                ->extraInputAttributes(['style' => 'min-height: 20rem;'])
                                ->required(),
                        ])
                        ->minItems(1)
                        ->maxItems(2)
                        ->addActionLabel('Tambah Bahasa'),
                ])->columnSpan(['lg' => 2]),

                Section::make()
                    ->schema([
                        Forms\Components\Select::make('category_id')->label('Kategori')
                            ->relationship('category', 'name')
                            ->native(false)
                            ->required(),
                        Forms\Components\Select::make('type_id')->label('Tipe')
                            ->relationship('type', 'name')
                            ->native(false)
                            ->required(),
                        Forms\Components\FileUpload::make('image')->label('Gambar Cover')
                            ->directory('storage/posts/images/' . date('Y/m'))
                            ->previewable(false)
                            ->required(fn($livewire) => $livewire instanceof \Filament\Resources\Pages\CreateRecord),
                        Forms\Components\TextInput::make('cover_image_alt_text')->label('Deskripsi Gambar Cover')
                            ->required()
                            ->helperText('Untuk Postingan Biaya Kuliah, harap diisi dengan "Biaya Kuliah"'),
                        Forms\Components\Placeholder::make('image')
                            ->label('Gambar Cover Tersimpan')
                            ->content(fn($record) => new HtmlString('<img src="' . ($record->image ? Storage::url($record->image) : asset('image/no-image.png')) . '"class="w-full rounded-lg" />'))
                            ->visible(fn($livewire) => $livewire instanceof \Filament\Resources\Pages\EditRecord),
                    ])->columnSpan(1),
            ])->columns(['lg' => 3]);
    }
}
