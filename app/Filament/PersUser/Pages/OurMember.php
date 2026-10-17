<?php

namespace App\Filament\PersUser\Pages;

use App\Models\Member;
use Filament\Pages\Page;
use Illuminate\Contracts\Support\Htmlable;

class OurMember extends Page
{
    protected string $view = 'filament.pers-user.pages.our-member';

    public static function getNavigationIcon(): ?string
    {
        return null;
    }

    public function getTitle(): string|Htmlable
    {
        return __('');
    }

    public static function getNavigationLabel(): string
    {
        return 'Our Members';
    }

    public function getGroupedMembers()
    {
        $members = Member::with(['position', 'department'])
            ->publiclyVisible()
            ->orderBy('position_id')
            ->orderBy('name')
            ->get()->filter(fn (Member $member) => $member->department && $member->position);

        return $members->groupBy(function ($member) {
            return $member->department_id;
        })->map(function ($departmentMembers) {
            return $departmentMembers->sortBy(function ($member) {
                return $member->position->level;
            });
        })->sortKeys();
    }

    public function getDepartments()
    {
        return \App\Models\Department::whereHas('members', function ($query) {
            $query->publiclyVisible();
        })->orderBy('id')->get();
    }

    public function getMembersNames()
    {
        $memberNames = Member::publiclyVisible()->select('name')->orderByDesc('created_at')->orderBy('id')->limit(100)->get();

        return $memberNames->shuffle();
    }
}
