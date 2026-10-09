<?php

namespace App\Filament\Resources\Writtens\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\RichEditor\TextColor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\HtmlString;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class WrittenForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('written.sections.author_information'))
                    ->schema([
                        ToggleButtons::make('name_or_pseudonym')
                            ->label(__('written.columns.author_information.name_or_pseudonym'))
                            ->options([
                                0 => __('written.columns.author_information.Name'),
                                1 => __('written.columns.author_information.Pseudonym'),
                            ])
                            ->default(0)
                            ->afterStateHydrated(function ($component, $state) {
                                $record = $component->getLivewire()->record;
                                if ($record) {
                                    if (! empty($record->author_name)) {
                                        $component->state(0);
                                    } elseif (! empty($record->pseudonym)) {
                                        $component->state(1);
                                    }
                                }
                            })
                            ->inline()
                            ->live()
                            ->columnSpanFull(),
                        TextInput::make('author_name')
                            ->label(__('written.columns.author_information.author_name'))
                            ->placeholder(__('written.columns.author_information.author_name_placeholder'))
                            ->required()
                            ->validationAttribute(__('validation.attributes.author_name'))
                            ->visible(fn (Get $get) => $get('name_or_pseudonym') == 0)
                            ->default(function () {
                                $user = Auth::user();
                                if ($user && $user->hasRole('user')) {
                                    return $user->name;
                                }

                                return null;
                            })
                            ->afterStateHydrated(function ($component, $state) {
                                $user = Auth::user();
                                if ($user && $user->hasRole('user') && empty($state)) {
                                    $component->state($user->name);
                                }
                            })
                            ->disabled(fn () => Auth::user()?->hasRole('user'))
                            ->dehydrated()
                            ->columnSpan(2),
                        TextInput::make('pseudonym')
                            ->label(__('written.columns.author_information.pseudonym'))
                            ->required()
                            ->placeholder(__('written.columns.author_information.pseudonym_placeholder'))
                            ->validationAttribute(__('validation.attributes.pseudonym'))
                            ->visible(fn (Get $get) => $get('name_or_pseudonym') == 1)
                            ->columnSpan(2),
                        TextInput::make('institution')
                            ->label(__('written.columns.author_information.institution'))
                            ->required()
                            ->placeholder(__('written.columns.author_information.institution_placeholder'))
                            ->validationAttribute(__('validation.attributes.institution')),
                        Fieldset::make(__('written.sections.social_media_profiles'))
                            ->schema([
                                TextInput::make('instagram_author')
                                    ->label(__('written.columns.author_information.instagram_author'))
                                    ->placeholder(__('written.columns.author_information.instagram_author_placeholder'))
                                    ->validationAttribute(__('validation.attributes.instagram_author'))
                                    ->helperText(__('written.columns.author_information.social_media_helpertext')),
                                TextInput::make('twitter_author')
                                    ->label(__('written.columns.author_information.twitter_author'))
                                    ->placeholder(__('written.columns.author_information.twitter_author_placeholder'))
                                    ->validationAttribute(__('validation.attributes.twitter_author')),
                                TextInput::make('linkedin_author')
                                    ->label(__('written.columns.author_information.linkedin_author'))
                                    ->placeholder(__('written.columns.author_information.linkedin_author_placeholder'))
                                    ->validationAttribute(__('validation.attributes.linkedin_author')),
                            ])->columns(3)->columnSpanFull(),
                    ])->columns(3)->columnSpanFull(),
                Section::make()
                    ->schema([
                        TextInput::make('title')
                            ->label(__('post.fields.title'))
                            ->placeholder(__('post.fields.title_placeholder'))
                            ->required()
                            ->validationAttribute(__('validation.attributes.title')),
                        FileUpload::make('featured_image')
                            ->label(__('written.columns.image'))
                            ->maxSize(5120)
                            ->disk(\App\Support\MediaStorage::WRITTEN_DISK)
                            ->visibility('private')
                            ->image()
                            ->acceptedFileTypes(\App\Support\ImageUpload::MIME_TYPES)
                            ->directory(fn (?\App\Models\Written $record) => \App\Support\MediaStorage::writtenDirectory($record?->user_id ?? auth()->id()))
                            ->getUploadedFileNameForStorageUsing(fn (TemporaryUploadedFile $file): string => \App\Support\ImageUpload::name($file))
                            ->columnSpanFull()
                            ->validationAttribute(__('validation.attributes.image')),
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
                            ->helperText(__('public_data.public_attachments'))
                            ->fileAttachmentsAcceptedFileTypes(\App\Support\ImageUpload::MIME_TYPES)
                            ->fileAttachmentsMaxSize(5120)
                            ->saveUploadedFileAttachmentUsing(fn (TemporaryUploadedFile $file, RichEditor $component): string => $file->storeAs($component->getFileAttachmentsDirectory(), \App\Support\ImageUpload::name($file), ['disk' => $component->getFileAttachmentsDiskName(), 'visibility' => 'public']))
                            ->fileAttachmentsDisk('public')
                            ->fileAttachmentsDirectory('writtens/images/'.date('Y/m'))
                            ->fileAttachmentsVisibility('public')
                            ->required()
                            ->validationAttribute(__('validation.attributes.content')),
                    ])->columnSpanFull(),
            ]);
    }
}
