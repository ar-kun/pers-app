<?php

namespace App\Filament\Resources\Members;

use App\Filament\Resources\Members\Pages\ManageMembers;
use App\Models\Member;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class MemberResource extends Resource
{
    protected static ?string $model = Member::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static ?string $recordTitleAttribute = 'name';

    public static function getNavigationGroup(): ?string
    {
        return __('navigation.navigation_group.settings_management');
    }

    public static function getNavigationLabel(): string
    {
        return __('member.name.navigation');
    }

    public static function getLabel(): ?string
    {
        return __('member.name.singular');
    }

    public static function getPluralLabel(): ?string
    {
        return __('member.name.plural');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                FileUpload::make('photo')
                    ->label(__('member.field.photo'))
                    ->image()
                        ->acceptedFileTypes(\App\Support\ImageUpload::MIME_TYPES)
                        ->getUploadedFileNameForStorageUsing(fn (\Livewire\Features\SupportFileUploads\TemporaryUploadedFile $file): string => \App\Support\ImageUpload::name($file))
                    ->columnSpanFull()
                    ->maxSize(5120)
                    ->directory('members')
                    ->disk(\App\Support\MediaStorage::PUBLIC_DISK)
                            ->visibility('public'),
                TextInput::make('name')
                    ->label(__('member.field.name'))
                    ->required(),
                TextInput::make('email')
                    ->label(__('member.field.email'))
                    ->email(),
                TextInput::make('phone')
                    ->label(__('member.field.phone'))
                    ->tel(),
                DatePicker::make('date_of_birth')
                    ->label(__('member.field.date_of_birth')),
                Textarea::make('bio')
                    ->label(__('member.field.bio'))
                    ->columnSpanFull(),
                Textarea::make('bio_en')
                    ->label(__('member.field.bio_en'))
                    ->columnSpanFull(),
                Select::make('position_id')
                    ->label(__('member.field.position'))
                    ->relationship('position', 'name')
                    ->required(),
                Select::make('department_id')
                    ->label(__('member.field.department'))
                    ->relationship('department', 'name')
                    ->required(),
                TextInput::make('social_instagram')
                    ->label(__('member.field.social_instagram')),
                TextInput::make('social_twitter')
                    ->label(__('member.field.social_twitter')),
                TextInput::make('social_linkedin')
                    ->label(__('member.field.social_linkedin')),
                ToggleButtons::make('is_active')
                    ->options([
                        1 => __('member.field.active'),
                        0 => __('member.field.inactive'),
                    ])
                    ->label(__('member.field.is_active'))
                    ->default(1)
                    ->inline(),
            ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                ImageEntry::make('photo')
                            ->disk(\App\Support\MediaStorage::PUBLIC_DISK)
                    ->label(__('member.column.photo'))
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('name')
                    ->label(__('member.column.name'))
                    ->columnSpanFull(),
                TextEntry::make('email')
                    ->label(__('member.column.email'))
                    ->placeholder('-'),
                TextEntry::make('phone')
                    ->label(__('member.column.phone'))
                    ->placeholder('-'),
                TextEntry::make('date_of_birth')
                    ->label(__('member.column.date_of_birth'))
                    ->date()
                    ->placeholder('-'),
                TextEntry::make('bio')
                    ->label(__('member.column.bio'))
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('bio_en')
                    ->label(__('member.column.bio_en'))
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('social_instagram')
                    ->label(__('member.column.social_instagram'))
                    ->placeholder('-'),
                TextEntry::make('social_twitter')
                    ->label(__('member.column.social_twitter'))
                    ->placeholder('-'),
                TextEntry::make('social_linkedin')
                    ->label(__('member.column.social_linkedin'))
                    ->placeholder('-'),
                TextEntry::make('position.name')
                    ->label(__('member.column.position')),
                TextEntry::make('department.name')
                    ->label(__('member.column.department')),
                IconEntry::make('is_active')
                    ->label(__('member.column.is_active'))
                    ->boolean(),
            ])->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([
                TextColumn::make('name')
                    ->label(__('member.column.name'))
                    ->searchable(),
                TextColumn::make('email')
                    ->label(__('member.column.email'))
                    ->searchable(),
                TextColumn::make('phone')
                    ->label(__('member.column.phone'))
                    ->searchable(),
                TextColumn::make('date_of_birth')
                    ->label(__('member.column.date_of_birth'))
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->date()
                    ->sortable(),
                TextColumn::make('position.name')
                    ->label(__('member.column.position'))
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->sortable(),
                TextColumn::make('department.name')
                    ->label(__('member.column.department'))
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->sortable(),
                TextColumn::make('social_instagram')
                    ->label(__('member.column.social_instagram'))
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
                TextColumn::make('social_twitter')
                    ->label(__('member.column.social_twitter'))
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
                TextColumn::make('social_linkedin')
                    ->label(__('member.column.social_linkedin'))
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
                IconColumn::make('is_active')
                    ->label(__('member.column.is_active'))
                    ->sortable()
                    ->boolean(),
                TextColumn::make('created_at')
                    ->label(__('stamp.created_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label(__('stamp.updated_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('deleted_at')
                    ->label(__('stamp.deleted_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_by')
                    ->label(__('stamp.created_by'))
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->sortable(),
                TextColumn::make('updated_by')
                    ->label(__('stamp.updated_by'))
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->sortable(),
                TextColumn::make('deleted_by')
                    ->label(__('stamp.deleted_by'))
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->sortable(),
            ])
            ->filters([
                TrashedFilter::make(),
                SelectFilter::make('position_id')
                    ->label(__('member.column.position'))
                    ->relationship('position', 'name'),
                SelectFilter::make('department_id')
                    ->label(__('member.column.department'))
                    ->relationship('department', 'name'),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
                ForceDeleteAction::make(),
                RestoreAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageMembers::route('/'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
