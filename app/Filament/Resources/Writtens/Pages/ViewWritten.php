<?php

namespace App\Filament\Resources\Writtens\Pages;

use App\Filament\Resources\Writtens\WrittenResource;
use App\Models\Language;
use App\Models\Written;
use App\Support\WrittenActions;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\RestoreAction;
use Filament\Forms;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\RichEditor\TextColor;
use Filament\Resources\Pages\ViewRecord;
use Filament\Schemas\Components\Utilities\Get;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\HtmlString;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class ViewWritten extends ViewRecord
{
    protected static string $resource = WrittenResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('approve')
                ->label(__('written.actions.approve'))
                ->icon('heroicon-o-check-circle')
                ->color('success')
                ->authorize(fn (Written $record): bool => Gate::allows('review', $record))
                ->requiresConfirmation()
                ->modalWidth('2xl')
                ->schema([
                    Forms\Components\FileUpload::make('image')
                        ->label(__('post.fields.image'))
                        ->helperText(__('public_data.public_cover'))
                        ->required()
                        ->image()
                        ->acceptedFileTypes(\App\Support\ImageUpload::MIME_TYPES)
                        ->maxSize(5120)
                        ->directory(\App\Support\MediaStorage::postDirectory(\App\Models\Type::WRITTEN_WORK))
                        ->disk(\App\Support\MediaStorage::PUBLIC_DISK)
                        ->visibility('public')
                        ->getUploadedFileNameForStorageUsing(fn (TemporaryUploadedFile $file): string => \App\Support\ImageUpload::name($file))
                        ->validationAttribute(__('validation.attributes.image')),

                    Forms\Components\Textarea::make('note')
                        ->label(__('editorial.note'))
                        ->maxLength(5000),

                    Forms\Components\ToggleButtons::make('add_another_language')
                        ->label(__('written.actions.add_another_language'))
                        ->options([
                            0 => __('written.options.no'),
                            1 => __('written.options.yes'),
                        ])
                        ->default(0)
                        ->inline()
                        ->live(),

                    Forms\Components\Select::make('language_id')->label(__('post.fields.language'))
                        ->options(fn () => Language::pluck('name', 'id')->toArray())
                        ->native(false)
                        ->required(fn (Get $get) => $get('add_another_language') == 1)
                        ->default(Language::EN)
                        ->disabled()
                        ->dehydrated()
                        ->validationAttribute(__('validation.attributes.language_id'))
                        ->visible(fn (Get $get) => $get('add_another_language') == 1),
                    Forms\Components\TextInput::make('title')
                        ->label(__('post.fields.title'))
                        ->placeholder(__('post.fields.title_placeholder'))
                        ->required(fn (Get $get) => $get('add_another_language') == 1)
                        ->validationAttribute(__('validation.attributes.title'))
                        ->visible(fn (Get $get) => $get('add_another_language') == 1),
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
                        ->fileAttachmentsDirectory('posts/images/'.date('Y/m'))
                        ->fileAttachmentsVisibility('public')
                        ->required(fn (Get $get) => $get('add_another_language') == 1)
                        ->validationAttribute(__('validation.attributes.content'))
                        ->visible(fn (Get $get) => $get('add_another_language') == 1),
                ])
                ->action(function ($record, $data) {
                    app(\App\Support\EditorialWorkflow::class)->approve(auth()->user(), $record, $data);
                    \Filament\Notifications\Notification::make()
                        ->title(__('written.notifications.approved_title'))->success()->send();
                })
                ->successRedirectUrl(fn (): string => WrittenResource::getUrl('index')),
            Action::make('reject')
                ->label(__('written.actions.reject'))
                ->icon('heroicon-o-x-circle')
                ->color('danger')
                ->authorize(fn (Written $record): bool => Gate::allows('review', $record))
                ->requiresConfirmation()
                ->schema([
                    Forms\Components\Select::make('status_id')
                        ->label(__('written.columns.status'))
                        ->options([
                            'rejected' => __('Reject'),
                            'revision_needed' => __('Request Revision'),
                        ])
                        ->default('rejected')
                        ->required()
                        ->in(['rejected', 'revision_needed'])
                        ->live(),
                    Forms\Components\Textarea::make('note')
                        ->label(__('written.columns.note'))
                        ->placeholder(__('written.columns.note_placeholder'))
                        ->required()
                        ->maxLength(5000)
                        ->rows(3),
                ])
                ->action(function ($record, $data) {
                    app(\App\Support\EditorialWorkflow::class)->reject(auth()->user(), $record, $data);
                    \Filament\Notifications\Notification::make()
                        ->title(__('written.notifications.rejected_title'))->success()->send();
                })
                ->successRedirectUrl(fn (): string => WrittenResource::getUrl('index')),
            Action::make('submit')
                ->label(__('written.actions.submit_for_review'))
                ->icon('heroicon-o-rocket-launch')
                ->authorize(fn (Written $record): bool => Gate::allows('submit', $record))
                ->requiresConfirmation()
                ->action(fn (Written $record) => app(WrittenActions::class)->submit(auth()->user(), $record))
                ->successRedirectUrl(fn (): string => WrittenResource::getUrl('index')),
            EditAction::make()
                ->icon('heroicon-o-pencil-square')
                ->color('warning'),
            DeleteAction::make()
                ->icon('heroicon-o-trash')
                ->requiresConfirmation()
                ->using(fn (Written $record) => app(WrittenActions::class)->delete(auth()->user(), $record)),
            RestoreAction::make()
                ->using(fn (Written $record) => app(WrittenActions::class)->restore(auth()->user(), $record))
                ->successRedirectUrl(fn (): string => WrittenResource::getUrl('index')),
        ];
    }

    public function getHeading(): string
    {
        return __('written.name.view');
    }
}
