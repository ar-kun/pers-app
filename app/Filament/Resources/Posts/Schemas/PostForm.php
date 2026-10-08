<?php

namespace App\Filament\Resources\Posts\Schemas;

use App\Models\Language;
use App\Models\Type;
use Filament\Actions\Action;
use Filament\Forms;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\RichEditor\TextColor;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\HtmlString;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('post.sections.post_translations'))
                    ->description(__('post.sections.post_translations_description'))
                    ->schema([
                        Forms\Components\Hidden::make('slug')
                            ->required(),
                        Forms\Components\Repeater::make('postTranslations')
                            ->hiddenLabel()
                            ->relationship(modifyQueryUsing: fn (Builder $query) => $query->orderBy('id', 'asc'))
                            ->reorderableWithDragAndDrop(false)
                            ->default([
                                ['language_id' => Language::ID],
                            ])
                            ->deleteAction(
                                fn (Action $action) => $action->requiresConfirmation(),
                            )
                            ->schema([
                                Forms\Components\Select::make('language_id')->label(__('post.fields.language'))
                                    ->options(fn () => Language::pluck('name', 'id')->toArray())
                                    ->native(false)
                                    ->distinct()
                                    ->disableOptionsWhenSelectedInSiblingRepeaterItems()
                                    ->required()
                                    ->validationAttribute(__('validation.attributes.language_id')),
                                Forms\Components\TextInput::make('title')
                                    ->label(__('post.fields.title'))
                                    ->placeholder(__('post.fields.title_placeholder'))
                                    ->afterStateUpdated(function (?string $state, Set $set, Get $get) {
                                        if ($get('language_id') === Language::ID) {
                                            $set('../../slug', \Illuminate\Support\Str::slug($state ?? ''));
                                        }
                                    })
                                    ->live(onBlur: true)
                                    ->required()
                                    ->validationAttribute(__('validation.attributes.title')),
                                RichEditor::make('content')
                                    ->label(__('post.fields.content'))
                                    ->aboveContent(new HtmlString('<p class="text-sm text-gray-500 mb-2">'.__('post.fields.content_help').'</p>'))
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
                                    ->fileAttachmentsAcceptedFileTypes(\App\Support\ImageUpload::MIME_TYPES)
                                    ->fileAttachmentsMaxSize(5120)
                                    ->saveUploadedFileAttachmentUsing(fn (TemporaryUploadedFile $file, RichEditor $component): string => $file->storeAs($component->getFileAttachmentsDirectory(), \App\Support\ImageUpload::name($file), ['disk' => $component->getFileAttachmentsDiskName(), 'visibility' => 'public']))
                                    ->fileAttachmentsDisk('public')
                                    ->fileAttachmentsDirectory('posts/images/'.date('Y/m'))
                                    ->fileAttachmentsVisibility('public')
                                    ->required()
                                    ->validationAttribute(__('validation.attributes.content')),
                            ])
                            ->minItems(1)
                            ->maxItems(2)
                            ->validationAttribute(__('validation.attributes.postTranslations'))
                            ->addActionLabel(__('post.buttons.add_language'))->collapsible(),
                    ])->columnSpan(['lg' => 2]),

                Section::make()
                    ->schema([
                        Forms\Components\Select::make('category_id')
                            ->label(__('post.fields.category'))
                            ->required()
                            ->relationship('category', 'name')
                            ->validationAttribute(__('validation.attributes.category_id')),
                        Forms\Components\Select::make('type_id')
                            ->label(__('post.fields.type'))
                            ->required()
                            ->relationship('type', 'name')
                            ->validationAttribute(__('validation.attributes.type_id')),
                        Forms\Components\FileUpload::make('image')
                            ->label(__('post.fields.image'))
                            ->required()
                            ->image()
                            ->acceptedFileTypes(\App\Support\ImageUpload::MIME_TYPES)
                            ->maxSize(5120)
                            ->directory(function (Get $get) {
                                $type = optional(\App\Models\Type::find($get('type_id')))->id;

                                return match (strtolower($type)) {
                                    Type::NEWS => 'post-news',
                                    Type::ANNOUNCEMENT => 'post-announcement',
                                    Type::WRITTEN_WORK => 'post-written-work',
                                    default => 'post-other',
                                };
                            })
                            ->visibility('public')
                            ->getUploadedFileNameForStorageUsing(fn (TemporaryUploadedFile $file): string => \App\Support\ImageUpload::name($file))
                            ->validationAttribute(__('validation.attributes.image')),
                    ])->columnSpan(1),
            ])->columns(['lg' => 3]);
    }
}
