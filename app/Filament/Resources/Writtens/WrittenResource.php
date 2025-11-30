<?php

namespace App\Filament\Resources\Writtens;

use App\Filament\Resources\Writtens\Pages\CreateWritten;
use App\Filament\Resources\Writtens\Pages\EditWritten;
use App\Filament\Resources\Writtens\Pages\ListWrittens;
use App\Filament\Resources\Writtens\Pages\ViewWritten;
use App\Filament\Resources\Writtens\Schemas\WrittenForm;
use App\Filament\Resources\Writtens\Schemas\WrittenInfolist;
use App\Filament\Resources\Writtens\Tables\WrittensTable;
use App\Models\Written;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class WrittenResource extends Resource
{
    protected static ?string $model = Written::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedFolderOpen;

    protected static ?string $recordTitleAttribute = 'title';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('user_id', auth()->id());
    }

    public static function getNavigationGroup(): ?string
    {
        return __('navigation.navigation_group.content_management');
    }

    public static function getNavigationLabel(): string
    {
        return __('written.name.navigation');
    }

    public static function getLabel(): ?string
    {
        return __('written.name.singular');
    }

    public static function getPluralLabel(): ?string
    {
        return __('written.name.plural');
    }

    public static function form(Schema $schema): Schema
    {
        return WrittenForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return WrittenInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return WrittensTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListWrittens::route('/'),
            'create' => CreateWritten::route('/create'),
            'view' => ViewWritten::route('/{record}'),
            'edit' => EditWritten::route('/{record}/edit'),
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
