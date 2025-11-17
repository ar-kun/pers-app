<?php

namespace App\Filament\Resources\Writtens\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\RichEditor\TextColor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\HtmlString;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class WrittenForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->schema([
                        TextInput::make('title')
                            ->label(__('post.fields.title'))
                            ->placeholder(__('post.fields.title_placeholder'))
                            ->required()
                            ->validationAttribute(__('validation.attributes.title')),
                        FileUpload::make('featured_image')
                            ->label(__('post.fields.image'))
                            ->maxSize(5120)
                            ->visibility('public')
                            ->image()
                            ->directory('writtens/featured-images')
                            ->getUploadedFileNameForStorageUsing(fn(TemporaryUploadedFile $file): string => (string) str($file->getClientOriginalName())
                                ->prepend('poster_' . date('U') . '_'))
                            ->columnSpanFull()
                            ->validationAttribute(__('validation.attributes.image')),
                        RichEditor::make('content')
                            ->label(__('post.fields.content'))
                            ->aboveContent(new HtmlString('<p class="text-sm text-gray-500 mb-2">' . __('post.fields.content_help') . '</p>'))
                            ->placeholder(__('post.fields.content_placeholder'))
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
                            ->fileAttachmentsDirectory('writtens/images/' . date('Y/m'))
                            ->fileAttachmentsVisibility('public')
                            ->required()
                            ->validationAttribute(__('validation.attributes.content')),
                    ])->columnSpanFull(),
            ]);
    }
}
