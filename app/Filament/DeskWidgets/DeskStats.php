<?php

namespace App\Filament\DeskWidgets;

use App\Models\DocumentControlRecord;
use App\Models\DocumentControlParty;
use App\Models\DocumentControlCash;
use App\Models\DocumentControlCrew;
use App\Models\DocumentControlSupply;
use App\Models\DocumentControlDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Document Control', (string) DocumentControlRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'PHP') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Document Control', (string) DocumentControlParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'PHP') . ' · live party rows')->color('primary'),            Stat::make('Money · Fablehouse', (string) DocumentControlCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'PHP') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Manila', (string) DocumentControlCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'PHP') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Document Control', (string) DocumentControlSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'PHP') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Fablehouse', (string) DocumentControlDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'PHP') . ' · live diary rows')->color('primary'),
        ];
    }
}
