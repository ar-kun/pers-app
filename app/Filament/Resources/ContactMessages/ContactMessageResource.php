<?php

namespace App\Filament\Resources\ContactMessages;

use App\Models\ContactMessage;
use App\Support\ContactMessages;
use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Gate;

class ContactMessageResource extends Resource
{
    protected static ?string $model = ContactMessage::class;

    public static function getNavigationLabel(): string
    {
        return __('contact.inbox');
    }

    public static function getModelLabel(): string
    {
        return __('contact.message');
    }

    public static function getPluralModelLabel(): string
    {
        return __('contact.inbox');
    }

    public static function getNavigationGroup(): ?string
    {
        return __('navigation.navigation_group.content_management');
    }

    public static function getNavigationBadge(): ?string
    {
        return static::canViewAny() ? (string) ContactMessage::where('status', 'unread')->count() : null;
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->components([
            TextEntry::make('email')->label('Email')->copyable(),
            TextEntry::make('message')->label(__('contact.message'))->columnSpanFull(),
            TextEntry::make('source')->label(__('contact.source')),
            TextEntry::make('status')->label(__('contact.status'))->formatStateUsing(fn ($state) => __('contact.'.$state)),
            TextEntry::make('created_at')->label(__('stamp.created_at'))->dateTime(),
            TextEntry::make('processor.name')->label(__('contact.processed_by'))->placeholder('—'),
        ]);
    }

    public static function table(Table $table): Table
    {
        $actions = [ViewAction::make()];
        foreach (ContactMessage::STATUSES as $status) {
            $actions[] = Action::make('mark_'.$status)->label(__('contact.mark_'.$status))
                ->authorize(fn (ContactMessage $record) => Gate::allows('update', $record))
                ->visible(fn (ContactMessage $record) => $record->status !== $status)
                ->action(fn (ContactMessage $record) => app(ContactMessages::class)->setStatus(auth()->user(), $record, $status));
        }

        return $table->columns([
            TextColumn::make('email')->label('Email')->searchable(),
            TextColumn::make('message')->label(__('contact.message'))->limit(60)->wrap(),
            TextColumn::make('source')->label(__('contact.source')),
            TextColumn::make('status')->label(__('contact.status'))->badge()->formatStateUsing(fn ($state) => __('contact.'.$state)),
            TextColumn::make('created_at')->label(__('stamp.created_at'))->dateTime()->sortable(),
        ])->filters([SelectFilter::make('status')->label(__('contact.status'))->options(collect(ContactMessage::STATUSES)->mapWithKeys(fn ($s) => [$s => __('contact.'.$s)])->all())])
            ->recordActions($actions)->defaultSort('id', 'desc');
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageContactMessages::route('/')];
    }
}
