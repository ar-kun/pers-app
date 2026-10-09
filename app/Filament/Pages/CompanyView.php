<?php

namespace App\Filament\Pages;

use App\Models\Company;
use App\Models\Language;
use App\Models\Mission;
use App\Models\Vision;
use BackedEnum;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\TextSize;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;

class CompanyView extends Page
{
    use HasPageShield;

    protected string $view = 'filament.pages.company-view';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingOffice2;

    protected static ?string $slug = 'company-profile';

    public static function getNavigationGroup(): ?string
    {
        return __('navigation.navigation_group.content_management');
    }

    public static function getNavigationLabel(): string
    {
        return __('company_profile.name.plural');
    }

    public static function getLabel(): ?string
    {
        return __('company_profile.name.singular');
    }

    public static function getPluralLabel(): ?string
    {
        return __('company_profile.name.plural');
    }

    public function getTitle(): string|Htmlable
    {
        if (request()->is('manage/shield/roles') || request()->is('manage/shield/roles/*')) {
            return __('company_profile.name.singular');
        }

        return '';
    }

    public ?Company $company = null;

    public function mount(): void
    {
        $this->company = Company::with(['visions.language', 'missions.language'])->first();

        if (! $this->company) {
            Notification::make()
                ->warning()
                ->title(__('company_profile.notifications.no_company_found'))
                ->body(__('company_profile.notifications.body_no_company_found'))
                ->send();
        }
    }

    public function editVisionAction(): Action
    {
        return Action::make('editVision')
            ->label(__('company_profile.buttons.vision.edit'))
            ->icon('heroicon-o-pencil-square')
            ->color('warning')
            ->modalHeading(__('company_profile.buttons.vision.edit'))
            ->modalWidth('2xl')
            ->fillForm(function (array $arguments) {
                $vision = Vision::find($arguments['vision']);

                return [
                    'language_id' => $vision->language_id,
                    'content' => $vision->content,
                    'is_active' => $vision->is_active,
                ];
            })
            ->schema([
                Select::make('language_id')
                    ->label(__('company_profile.field.language'))
                    ->options(Language::pluck('name', 'id'))
                    ->required()
                    ->disabled()
                    ->native(false)
                    ->searchable(),

                Textarea::make('content')
                    ->label(__('company_profile.name.vision').' '.__('company_profile.field.content'))
                    ->required()
                    ->rows(4)
                    ->columnSpanFull(),

                Toggle::make('is_active')
                    ->label(__('company_profile.field.active'))
                    ->inline(false),
            ])
            ->action(function (array $data, array $arguments) {
                $vision = Vision::find($arguments['vision']);
                $vision->update($data);
                $this->company->load('visions.language');

                Notification::make()
                    ->success()
                    ->title(__('company_profile.notifications.vision.updated'))
                    ->body(__('company_profile.notifications.vision.body_updated'))
                    ->send();
            })
            ->visible(fn () => auth()->user()->can('update_vision'));
    }

    public function deleteVisionAction(): Action
    {
        return Action::make('deleteVision')
            ->label(__('company_profile.buttons.vision.delete'))
            ->icon('heroicon-o-trash')
            ->color('danger')
            ->requiresConfirmation()
            ->modalHeading(__('company_profile.buttons.vision.delete'))
            ->modalDescription(__('company_profile.buttons.vision.delete_confirmation'))
            ->action(function (array $arguments) {
                $vision = Vision::find($arguments['vision']);
                $vision->delete();
                $this->company->load('visions.language');

                Notification::make()
                    ->success()
                    ->title(__('company_profile.notifications.vision.deleted'))
                    ->body(__('company_profile.notifications.vision.body_deleted'))
                    ->send();
            })
            ->visible(fn () => auth()->user()->can('delete_vision'));
    }

    public function editMissionAction(): Action
    {
        return Action::make('editMission')
            ->label(__('company_profile.buttons.mission.edit'))
            ->icon('heroicon-o-pencil-square')
            ->color('warning')
            ->modalHeading(__('company_profile.buttons.mission.edit'))
            ->modalWidth('2xl')
            ->fillForm(function (array $arguments) {
                $mission = Mission::find($arguments['mission']);

                return [
                    'language_id' => $mission->language_id,
                    'content' => $mission->content,
                    'is_active' => $mission->is_active,
                ];
            })
            ->schema([
                Select::make('language_id')
                    ->label(__('company_profile.field.language'))
                    ->options(Language::pluck('name', 'id'))
                    ->required()
                    ->disabled()
                    ->native(false)
                    ->searchable(),

                Textarea::make('content')
                    ->label(__('company_profile.name.mission').' '.__('company_profile.field.content'))
                    ->required()
                    ->rows(4)
                    ->columnSpanFull(),

                Toggle::make('is_active')
                    ->label(__('company_profile.field.active'))
                    ->inline(false),
            ])
            ->action(function (array $data, array $arguments) {
                $mission = Mission::find($arguments['mission']);
                $mission->update($data);
                $this->company->load('missions.language');

                Notification::make()
                    ->success()
                    ->title(__('company_profile.notifications.mission.updated'))
                    ->body(__('company_profile.notifications.mission.body_updated'))
                    ->send();
            })
            ->visible(fn () => auth()->user()->can('update_mission'));
    }

    public function deleteMissionAction(): Action
    {
        return Action::make('deleteMission')
            ->label(__('company_profile.buttons.mission.delete'))
            ->icon('heroicon-o-trash')
            ->color('danger')
            ->requiresConfirmation()
            ->modalHeading(__('company_profile.buttons.mission.delete'))
            ->modalDescription(__('company_profile.buttons.mission.delete_confirmation'))
            ->action(function (array $arguments) {
                $mission = Mission::find($arguments['mission']);
                $mission->delete();
                $this->company->load('missions.language');

                Notification::make()
                    ->success()
                    ->title(__('company_profile.notifications.mission.deleted'))
                    ->body(__('company_profile.notifications.mission.body_deleted'))
                    ->send();
            })
            ->visible(fn () => auth()->user()->can('delete_mission'));
    }

    public function infolist(Schema $schema): Schema
    {
        return $schema
            ->record($this->company)
            ->schema([
                Section::make(__('company_profile.Company Information'))
                    ->description(__('company_profile.Company profile and contact details'))
                    ->schema([
                        ImageEntry::make('logo')
                            ->disk(\App\Support\MediaStorage::PUBLIC_DISK)
                            ->label(__('company_profile.columns.company_logo'))
                            ->size(120)
                            ->circular()
                            ->defaultImageUrl(url('/images/placeholder-logo.png'))
                            ->columnSpanFull(),
                        TextEntry::make('name')
                            ->label(__('company_profile.columns.company_name'))
                            ->size(TextSize::Large)
                            ->weight('bold')
                            ->color('primary'),
                        TextEntry::make('email')
                            ->label(__('company_profile.columns.email'))
                            ->icon('heroicon-o-envelope')
                            ->copyable()
                            ->color('gray'),
                        TextEntry::make('phone')
                            ->label(__('company_profile.columns.phone'))
                            ->icon('heroicon-o-phone')
                            ->copyable()
                            ->color('gray'),
                        TextEntry::make('address')
                            ->label(__('company_profile.columns.address'))
                            ->icon('heroicon-o-map-pin')
                            ->columnSpanFull(),
                        TextEntry::make('about')
                            ->label(__('company_profile.columns.about_in', ['language' => 'Indonesian']))
                            ->markdown()
                            ->columnSpanFull(),
                        TextEntry::make('about_en')
                            ->label(__('company_profile.columns.about_in', ['language' => 'English']))
                            ->markdown()
                            ->columnSpanFull(),
                    ])
                    ->columns(3)
                    ->collapsible(),
            ]);
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('editCompany')
                ->label(__('company_profile.buttons.company.edit'))
                ->icon('heroicon-o-pencil-square')
                ->color('warning')
                ->modalHeading(__('company_profile.buttons.company.edit'))
                ->modalWidth('3xl')
                ->fillForm(fn () => [
                    'name' => $this->company->name,
                    'email' => $this->company->email,
                    'phone' => $this->company->phone,
                    'address' => $this->company->address,
                    'about' => $this->company->about,
                    'about_en' => $this->company->about_en,
                ])
                ->schema([
                    FileUpload::make('logo')
                        ->label(__('company_profile.field.company_logo'))
                        ->image()
                        ->acceptedFileTypes(\App\Support\ImageUpload::MIME_TYPES)
                        ->getUploadedFileNameForStorageUsing(fn (\Livewire\Features\SupportFileUploads\TemporaryUploadedFile $file): string => \App\Support\ImageUpload::name($file))
                        ->imageEditor()
                        ->imageEditorAspectRatios([
                            '1:1',
                        ])
                        ->directory('company-logos')
                        ->disk(\App\Support\MediaStorage::PUBLIC_DISK)
                            ->visibility('public')
                        ->columnSpanFull(),
                    TextInput::make('name')
                        ->label(__('company_profile.field.company_name'))
                        ->required()
                        ->maxLength(255),
                    TextInput::make('email')
                        ->label(__('company_profile.field.email'))
                        ->email()
                        ->maxLength(255),
                    TextInput::make('phone')
                        ->label(__('company_profile.field.phone'))
                        ->tel()
                        ->maxLength(255),
                    Textarea::make('address')
                        ->label(__('company_profile.field.address'))
                        ->rows(3)
                        ->columnSpanFull(),
                    Textarea::make('about')
                        ->label(__('company_profile.field.about_in', ['language' => 'Indonesian']))
                        ->rows(5)
                        ->columnSpanFull(),
                    Textarea::make('about_en')
                        ->label(__('company_profile.field.about_in', ['language' => 'English']))
                        ->rows(5)
                        ->columnSpanFull(),
                ])
                ->action(function (array $data) {
                    $this->company->update($data);
                    $this->company->refresh();

                    Notification::make()
                        ->success()
                        ->title(__('company_profile.notifications.company.updated'))
                        ->body(__('company_profile.notifications.company.body_updated'))
                        ->send();
                }),

            Action::make('createVision')
                ->label(__('company_profile.buttons.vision.add'))
                ->icon('heroicon-o-plus')
                ->color('success')
                ->modalHeading(__('company_profile.buttons.vision.add'))
                ->modalWidth('4xl')
                ->fillForm(function () {
                    $languages = Language::all();
                    $visions = [];

                    foreach ($languages as $language) {
                        $visions[] = [
                            'language_id' => $language->id,
                            'language_name' => $language->name,
                            'content' => '',
                            'is_active' => true,
                        ];
                    }

                    return ['visions' => $visions];
                })
                ->schema([
                    Repeater::make('visions')
                        ->schema([
                            Hidden::make('language_id')
                                ->required(),
                            TextInput::make('language_name')
                                ->label(__('company_profile.field.language'))
                                ->disabled()
                                ->dehydrated(false)
                                ->columnSpanFull(),
                            Textarea::make('content')
                                ->label(__('company_profile.name.vision').' '.__('company_profile.field.content'))
                                ->required()
                                ->rows(4)
                                ->columnSpanFull()
                                ->placeholder(__('company_profile.field.content_placeholder', ['name' => __('company_profile.name.vision')])),
                            Toggle::make('is_active')
                                ->label(__('company_profile.field.active'))
                                ->default(true)
                                ->inline(false),
                        ])
                        ->columns(1)
                        ->defaultItems(0)
                        ->addable(false)
                        ->deletable(false)
                        ->reorderable(false)
                        ->collapsible()
                        ->itemLabel(fn (array $state): ?string => $state['language_name'] ?? null)
                        ->columnSpanFull(),
                ])
                ->action(function (array $data) {
                    foreach ($data['visions'] as $visionData) {
                        if (! empty($visionData['content'])) {
                            Vision::create([
                                'company_id' => $this->company->id,
                                'language_id' => $visionData['language_id'],
                                'content' => $visionData['content'],
                                'is_active' => $visionData['is_active'] ?? true,
                            ]);
                        }
                    }

                    $this->company->load('visions.language');

                    Notification::make()
                        ->success()
                        ->title(__('company_profile.notifications.vision.created'))
                        ->body(__('company_profile.notifications.vision.body_created'))
                        ->send();
                })
                ->visible(fn () => auth()->user()->can('create_vision')),

            Action::make('createMission')
                ->label(__('company_profile.buttons.mission.add'))
                ->icon('heroicon-o-plus')
                ->color('success')
                ->modalHeading(__('company_profile.buttons.mission.add'))
                ->modalWidth('4xl')
                ->fillForm(function () {
                    $languages = Language::all();
                    $missions = [];

                    foreach ($languages as $language) {
                        $missions[] = [
                            'language_id' => $language->id,
                            'language_name' => $language->name,
                            'content' => '',
                            'is_active' => true,
                        ];
                    }

                    return ['missions' => $missions];
                })
                ->schema([
                    Repeater::make('missions')
                        ->schema([
                            Hidden::make('language_id')
                                ->required(),
                            TextInput::make('language_name')
                                ->label(__('company_profile.field.language'))
                                ->disabled()
                                ->dehydrated(false)
                                ->columnSpanFull(),
                            Textarea::make('content')
                                ->label(__('company_profile.name.mission').' '.__('company_profile.field.content'))
                                ->required()
                                ->rows(4)
                                ->columnSpanFull()
                                ->placeholder(__('company_profile.field.content_placeholder', ['name' => __('company_profile.name.mission')])),
                            Toggle::make('is_active')
                                ->label(__('company_profile.field.active'))
                                ->default(true)
                                ->inline(false),
                        ])
                        ->columns(1)
                        ->defaultItems(0)
                        ->addable(false)
                        ->deletable(false)
                        ->reorderable(false)
                        ->collapsible()
                        ->itemLabel(fn (array $state): ?string => $state['language_name'] ?? 'Mission')
                        ->columnSpanFull(),
                ])
                ->action(function (array $data) {
                    foreach ($data['missions'] as $missionData) {
                        if (! empty($missionData['content'])) {
                            Mission::create([
                                'company_id' => $this->company->id,
                                'language_id' => $missionData['language_id'],
                                'content' => $missionData['content'],
                                'is_active' => $missionData['is_active'] ?? true,
                            ]);
                        }
                    }

                    $this->company->load('missions.language');

                    Notification::make()
                        ->success()
                        ->title(__('company_profile.notifications.mission.created'))
                        ->body(__('company_profile.notifications.mission.body_created'))
                        ->send();
                })
                ->visible(fn () => auth()->user()->can('create_mission')),
        ];
    }
}
