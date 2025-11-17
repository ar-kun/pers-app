<?php

namespace App\Filament\Resources\Posts\Pages;

use App\Filament\Resources\Posts\PostResource;
use App\Models\Status;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListPosts extends ListRecords
{
    protected static string $resource = PostResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->icon('heroicon-o-plus'),
        ];
    }

    public function getTabs(): array
    {
        return [
            __('post.tabs.all') => Tab::make(),
            __('post.tabs.published') => Tab::make()
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status_id', Status::APPROVED)),
            __('post.tabs.archived') => Tab::make()
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status_id', Status::ARCHIVED)),
        ];
    }
}
