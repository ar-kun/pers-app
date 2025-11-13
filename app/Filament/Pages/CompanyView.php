<?php

namespace App\Filament\Pages;

use App\Models\Company;
use App\Models\Mission;
use App\Models\Vision;
use App\Models\Language;
use Filament\Pages\Page;
use BackedEnum;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;
use Filament\Support\Icons\Heroicon;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Support\Enums\TextSize;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Hidden;
use Filament\Notifications\Notification;
use Filament\Support\Enums\IconPosition;
use Illuminate\Contracts\Support\Htmlable;

class CompanyView extends Page
{
    use HasPageShield;

    protected string $view = 'filament.pages.company-view';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingOffice2;

    protected static ?string $slug = 'company-profile';

    public static function getNavigationGroup(): ?string
    {
        return __('Profile');
    }

    public static function getNavigationLabel(): string
    {
        return __('Company Profile');
    }

    public static function getLabel(): ?string
    {
        return __('Company');
    }

    public static function getPluralLabel(): ?string
    {
        return __('Companies');
    }

    public function getTitle(): string|Htmlable
    {
        if (request()->is('manage/shield/roles') || request()->is('manage/shield/roles/*')) {
            return __('Company Profile');
        }
        return '';
    }

    public ?Company $company = null;

    public function mount(): void
    {
        $this->company = Company::with(['visions.language', 'missions.language'])->first();

        if (!$this->company) {
            Notification::make()
                ->warning()
                ->title(__('No company found'))
                ->body(__('Please create a company first.'))
                ->send();
        }
    }

    public function editVisionAction(): Action
    {
        return Action::make('editVision')
            ->label(__('Edit'))
            ->icon('heroicon-o-pencil')
            ->color('warning')
            ->modalHeading(__('Edit Vision'))
            ->modalWidth('2xl')
            ->fillForm(function (array $arguments) {
                $vision = Vision::find($arguments['vision']);
                return [
                    'language_id' => $vision->language_id,
                    'content' => $vision->content,
                    'is_active' => $vision->is_active,
                ];
            })
            ->form([
                Select::make('language_id')
                    ->label(__('Language'))
                    ->options(Language::pluck('name', 'id'))
                    ->required()
                    ->disabled()
                    ->native(false)
                    ->searchable(),

                Textarea::make('content')
                    ->label(__('Vision Content'))
                    ->required()
                    ->rows(4)
                    ->columnSpanFull(),

                Toggle::make('is_active')
                    ->label(__('Active'))
                    ->inline(false),
            ])
            ->action(function (array $data, array $arguments) {
                $vision = Vision::find($arguments['vision']);
                $vision->update($data);
                $this->company->load('visions.language');

                Notification::make()
                    ->success()
                    ->title(__('Vision updated'))
                    ->body(__('The vision has been updated successfully.'))
                    ->send();
            })
            ->visible(fn() => auth()->user()->can('update_vision'));
    }

    public function deleteVisionAction(): Action
    {
        return Action::make('deleteVision')
            ->label(__('Delete'))
            ->icon('heroicon-o-trash')
            ->color('danger')
            ->requiresConfirmation()
            ->modalHeading(__('Delete Vision'))
            ->modalDescription(__('Are you sure you want to delete this vision? This action cannot be undone.'))
            ->action(function (array $arguments) {
                $vision = Vision::find($arguments['vision']);
                $vision->delete();
                $this->company->load('visions.language');

                Notification::make()
                    ->success()
                    ->title(__('Vision deleted'))
                    ->body(__('The vision has been deleted successfully.'))
                    ->send();
            })
            ->visible(fn() => auth()->user()->can('delete_vision'));
    }

    public function editMissionAction(): Action
    {
        return Action::make('editMission')
            ->label(__('Edit'))
            ->icon('heroicon-o-pencil')
            ->color('warning')
            ->modalHeading(__('Edit Mission'))
            ->modalWidth('2xl')
            ->fillForm(function (array $arguments) {
                $mission = Mission::find($arguments['mission']);
                return [
                    'language_id' => $mission->language_id,
                    'content' => $mission->content,
                    'is_active' => $mission->is_active,
                ];
            })
            ->form([
                Select::make('language_id')
                    ->label(__('Language'))
                    ->options(Language::pluck('name', 'id'))
                    ->required()
                    ->disabled()
                    ->native(false)
                    ->searchable(),

                Textarea::make('content')
                    ->label(__('Mission Content'))
                    ->required()
                    ->rows(4)
                    ->columnSpanFull(),

                Toggle::make('is_active')
                    ->label(__('Active'))
                    ->inline(false),
            ])
            ->action(function (array $data, array $arguments) {
                $mission = Mission::find($arguments['mission']);
                $mission->update($data);
                $this->company->load('missions.language');

                Notification::make()
                    ->success()
                    ->title(__('Mission updated'))
                    ->body(__('The mission has been updated successfully.'))
                    ->send();
            })
            ->visible(fn() => auth()->user()->can('update_mission'));
    }

    public function deleteMissionAction(): Action
    {
        return Action::make('deleteMission')
            ->label(__('Delete'))
            ->icon('heroicon-o-trash')
            ->color('danger')
            ->requiresConfirmation()
            ->modalHeading(__('Delete Mission'))
            ->modalDescription(__('Are you sure you want to delete this mission? This action cannot be undone.'))
            ->action(function (array $arguments) {
                $mission = Mission::find($arguments['mission']);
                $mission->delete();
                $this->company->load('missions.language');

                Notification::make()
                    ->success()
                    ->title(__('Mission deleted'))
                    ->body(__('The mission has been deleted successfully.'))
                    ->send();
            })
            ->visible(fn() => auth()->user()->can('delete_mission'));
    }

    public function infolist(Schema $schema): Schema
    {
        return $schema
            ->record($this->company)
            ->schema([
                Section::make(__('Company Information'))
                    ->description(__('Company profile and contact details'))
                    ->schema([
                        ImageEntry::make('logo')
                            ->label(__('Logo'))
                            ->size(120)
                            ->circular()
                            ->defaultImageUrl(url('/images/placeholder-logo.png'))
                            ->columnSpanFull(),
                        TextEntry::make('name')
                            ->label(__('Company Name'))
                            ->size(TextSize::Large)
                            ->weight('bold')
                            ->color('primary'),
                        TextEntry::make('email')
                            ->label(__('Email'))
                            ->icon('heroicon-o-envelope')
                            ->copyable()
                            ->color('gray'),
                        TextEntry::make('phone')
                            ->label(__('Phone'))
                            ->icon('heroicon-o-phone')
                            ->copyable()
                            ->color('gray'),
                        TextEntry::make('address')
                            ->label(__('Address'))
                            ->icon('heroicon-o-map-pin')
                            ->columnSpanFull(),
                        TextEntry::make('about')
                            ->label(__('About (Indonesian)'))
                            ->markdown()
                            ->columnSpanFull(),
                        TextEntry::make('about_en')
                            ->label(__('About (English)'))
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
                ->label(__('Edit Company'))
                ->icon('heroicon-o-pencil-square')
                ->color('warning')
                ->modalHeading(__('Edit Company Information'))
                ->modalWidth('3xl')
                ->fillForm(fn() => [
                    'name' => $this->company->name,
                    'email' => $this->company->email,
                    'phone' => $this->company->phone,
                    'address' => $this->company->address,
                    'about' => $this->company->about,
                    'about_en' => $this->company->about_en,
                ])
                ->schema([
                    FileUpload::make('logo')
                        ->label(__('Company Logo'))
                        ->image()
                        ->imageEditor()
                        ->imageEditorAspectRatios([
                            '1:1',
                        ])
                        ->directory('company-logos')
                        ->visibility('public')
                        ->columnSpanFull(),
                    TextInput::make('name')
                        ->label(__('Company Name'))
                        ->required()
                        ->maxLength(255),
                    TextInput::make('email')
                        ->label(__('Email'))
                        ->email()
                        ->maxLength(255),
                    TextInput::make('phone')
                        ->label(__('Phone'))
                        ->tel()
                        ->maxLength(255),
                    Textarea::make('address')
                        ->label(__('Address'))
                        ->rows(3)
                        ->columnSpanFull(),
                    Textarea::make('about')
                        ->label(__('About (Indonesian)'))
                        ->rows(5)
                        ->columnSpanFull(),
                    Textarea::make('about_en')
                        ->label(__('About (English)'))
                        ->rows(5)
                        ->columnSpanFull(),
                ])
                ->action(function (array $data) {
                    $this->company->update($data);
                    $this->company->refresh();

                    Notification::make()
                        ->success()
                        ->title(__('Company updated'))
                        ->body(__('The company information has been updated successfully.'))
                        ->send();
                }),

            Action::make('createVision')
                ->label(__('Add Vision'))
                ->icon('heroicon-o-plus')
                ->color('success')
                ->modalHeading(__('Create New Vision'))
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
                                ->label(__('Language'))
                                ->disabled()
                                ->dehydrated(false)
                                ->columnSpanFull(),

                            Textarea::make('content')
                                ->label(__('Vision Content'))
                                ->required()
                                ->rows(4)
                                ->columnSpanFull()
                                ->placeholder(__('Enter vision for this language...')),

                            Toggle::make('is_active')
                                ->label(__('Active'))
                                ->default(true)
                                ->inline(false),
                        ])
                        ->columns(1)
                        ->defaultItems(0)
                        ->addable(false)
                        ->deletable(false)
                        ->reorderable(false)
                        ->collapsible()
                        ->itemLabel(fn(array $state): ?string => $state['language_name'] ?? null)
                        ->columnSpanFull(),
                ])
                ->action(function (array $data) {
                    foreach ($data['visions'] as $visionData) {
                        if (!empty($visionData['content'])) {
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
                        ->title(__('Visions created'))
                        ->body(__('The visions have been created successfully.'))
                        ->send();
                })
                ->visible(fn() => auth()->user()->can('create_vision')),

            Action::make('createMission')
                ->label(__('Add Mission'))
                ->icon('heroicon-o-plus')
                ->color('success')
                ->modalHeading(__('Create New Mission'))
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
                                ->label(__('Language'))
                                ->disabled()
                                ->dehydrated(false)
                                ->columnSpanFull(),

                            Textarea::make('content')
                                ->label(__('Mission Content'))
                                ->required()
                                ->rows(4)
                                ->columnSpanFull()
                                ->placeholder(__('Enter mission for this language...')),

                            Toggle::make('is_active')
                                ->label(__('Active'))
                                ->default(true)
                                ->inline(false),
                        ])
                        ->columns(1)
                        ->defaultItems(0)
                        ->addable(false)
                        ->deletable(false)
                        ->reorderable(false)
                        ->collapsible()
                        ->itemLabel(fn(array $state): ?string => $state['language_name'] ?? 'Mission')
                        ->columnSpanFull(),
                ])
                ->action(function (array $data) {
                    foreach ($data['missions'] as $missionData) {
                        if (!empty($missionData['content'])) {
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
                        ->title(__('Missions created'))
                        ->body(__('The missions have been created successfully.'))
                        ->send();
                })
                ->visible(fn() => auth()->user()->can('create_mission')),
        ];
    }
}
