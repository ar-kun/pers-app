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
        // Fetch active members with relationships to avoid N+1 problem
        $members = Member::with(['position', 'department'])
            ->where('is_active', true)
            ->orderBy('position_id')
            ->orderBy('name')
            ->get();

        // Group members by department
        return $members->groupBy(function ($member) {
            return $member->department->id;
        })->map(function ($departmentMembers) {
            // Sort members within each department by position level (hierarchy)
            return $departmentMembers->sortBy(function ($member) {
                return $member->position->level;
            });
        })->sortKeys();
    }

    public function getDepartments()
    {
        return \App\Models\Department::whereHas('members', function ($query) {
            $query->where('is_active', true);
        })->orderBy('name')->get();
    }

    public function getMembersNames()
    {
        $memberNames = Member::select('name')->orderBy('name')->get();
        $departmentNames = \App\Models\Department::select('name')->orderBy('name')->get();

        // dd($memberNames->shuffle());
        return $memberNames->shuffle();
    }
}
