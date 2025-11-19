<?php

namespace App\Filament\Resources\Writtens\Pages;

use App\Filament\Resources\Writtens\WrittenResource;
use App\Models\Status;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListWrittens extends ListRecords
{
    protected static string $resource = WrittenResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    public function getTabs(): array
    {
        return [
            __('written.tabs.your_writtens') => Tab::make()
                ->modifyQueryUsing(fn (Builder $query) => $query->where('user_id', auth()->user()->id))
                ->visible(fn () => auth()->user()->hasRole('user')),
            __('written.tabs.admin_submitted_writtens') => Tab::make()
                ->modifyQueryUsing(fn (Builder $query) => $query->whereHas('user.roles', function ($q) {
                    $q->where('name', 'super_admin');
                }))
                ->visible(fn () => auth()->user()->hasRole('super_admin')),
            __('written.tabs.writtens_submission') => Tab::make()
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status_id', Status::PENDING))
                ->visible(fn () => auth()->user()->hasRole('super_admin')),
        ];
    }
}
