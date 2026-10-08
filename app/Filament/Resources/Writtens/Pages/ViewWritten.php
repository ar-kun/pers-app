<?php

namespace App\Filament\Resources\Writtens\Pages;

use App\Filament\Resources\Writtens\WrittenResource;
use App\Models\Language;
use App\Models\Post;
use App\Models\Status;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\RichEditor\TextColor;
use Filament\Resources\Pages\ViewRecord;
use Filament\Schemas\Components\Utilities\Get;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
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
                ->visible(fn ($record) => $record->status_id === Status::PENDING)
                ->requiresConfirmation()
                ->modalWidth('2xl')
                ->schema([
                    Forms\Components\FileUpload::make('image')
                        ->label(__('post.fields.image'))
                        ->required()
                        ->image()
                        ->acceptedFileTypes(\App\Support\ImageUpload::MIME_TYPES)
                        ->maxSize(5120)
                        ->directory('post/post-written-work')
                        ->visibility('public')
                        ->getUploadedFileNameForStorageUsing(fn (TemporaryUploadedFile $file): string => \App\Support\ImageUpload::name($file))
                        ->validationAttribute(__('validation.attributes.image')),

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
                    DB::transaction(function () use ($record, $data) {
                        $slug = Str::slug($record->title);

                        $originalSlug = $slug;
                        $counter = 1;
                        while (Post::where('slug', $slug)->exists()) {
                            $slug = $originalSlug.'-'.$counter;
                            $counter++;
                        }

                        $post = Post::create([
                            'written_id' => $record->id,
                            'slug' => $slug,
                            'image' => $data['image'],
                            'category_id' => \App\Models\Category::KARYA_TULIS,
                            'type_id' => \App\Models\Type::WRITTEN_WORK,
                            'status_id' => Status::APPROVED,
                            'published_at' => null,
                            'created_by' => $record->user_id,
                            'updated_by' => auth()->id(),
                        ]);

                        $post->postTranslations()->create([
                            'language_id' => Language::ID,
                            'title' => $record->title,
                            'content' => $record->content,
                            'created_by' => $record->user_id,
                            'updated_by' => auth()->id(),
                        ]);

                        if ($data['add_another_language'] == 1) {
                            $post->postTranslations()->create([
                                'language_id' => $data['language_id'],
                                'title' => $data['title'],
                                'content' => $data['content'],
                                'created_by' => $record->user_id,
                                'updated_by' => auth()->id(),
                            ]);
                        }

                        $record->status_id = Status::APPROVED;
                        $record->save();
                    });

                    \Filament\Notifications\Notification::make()
                        ->title(__('written.notifications.approved_title'))
                        ->body(__('written.notifications.approved_body'))
                        ->success()
                        ->sendToDatabase(User::withTrashed()->findOrFail($record->user_id))
                        ->send();
                })
                ->disabled(fn ($record) => $record->status_id === Status::APPROVED || $record->status_id === Status::REJECTED || $record->status_id === Status::PUBLISHED)
                ->visible(fn ($record) => auth()->user()->can('review_writtens') && ($record->status_id !== Status::DRAFT && $record->status_id !== Status::REVISION_NEEDED)),
            Action::make('reject')
                ->label(__('written.actions.reject'))
                ->icon('heroicon-o-x-circle')
                ->color('danger')
                ->visible(fn ($record) => $record->status_id === Status::PENDING)
                ->requiresConfirmation()
                ->schema([
                    Forms\Components\Select::make('status_id')
                        ->label(__('written.columns.status'))
                        ->options([
                            'rejected' => __('Reject'),
                            'revision_needed' => __('Request Revision'),
                        ])
                        ->default('rejected')
                        ->live(),
                    Forms\Components\Textarea::make('note')
                        ->label(__('written.columns.note'))
                        ->placeholder(__('written.columns.note_placeholder'))
                        ->rows(3),
                ])
                ->action(function ($record, $data) {
                    $record->status_id = $data['status_id'] == 'rejected' ? Status::REJECTED : Status::REVISION_NEEDED;
                    $record->note = $data['note'];
                    $record->save();

                    \Filament\Notifications\Notification::make()
                        ->title(__('written.notifications.rejected_title'))
                        ->body(__('written.notifications.rejected_body'))
                        ->danger()
                        ->sendToDatabase(User::withTrashed()->findOrFail($record->user_id))
                        ->send();
                })
                ->disabled(fn ($record) => $record->status_id === Status::APPROVED || $record->status_id === Status::REJECTED || $record->status_id === Status::PUBLISHED)
                ->visible(fn ($record) => auth()->user()->can('review_writtens') && ($record->status_id !== Status::DRAFT && $record->status_id !== Status::REVISION_NEEDED)),
            Action::make('submit')
                ->label(__('written.actions.submit_for_review'))
                ->icon('heroicon-o-rocket-launch')
                ->visible(fn ($record) => in_array($record->status_id, [Status::DRAFT, Status::REVISION_NEEDED]) && auth()->user()->id === $record->user_id)
                ->requiresConfirmation()
                ->action(function ($record) {
                    $record->status_id = Status::PENDING;
                    $record->save();
                }),
            EditAction::make()
                ->icon('heroicon-o-pencil-square')
                ->color('warning')
                ->visible(fn ($record) => in_array($record->status_id, [Status::DRAFT, Status::REVISION_NEEDED]) && auth()->user()->id === $record->user_id),
            DeleteAction::make()
                ->icon('heroicon-o-trash')
                ->requiresConfirmation()
                ->visible(fn ($record) => in_array($record->status_id, [Status::DRAFT, Status::REVISION_NEEDED]) && auth()->user()->id === $record->user_id),
        ];
    }

    public function getHeading(): string
    {
        return __('written.name.view');
    }
}
