<?php

namespace App\Filament\DeskWidgets;

use App\Models\MenuEngineeringRecord;
use App\Models\MenuEngineeringParty;
use App\Models\MenuEngineeringCash;
use App\Models\MenuEngineeringCrew;
use App\Models\MenuEngineeringSupply;
use App\Models\MenuEngineeringDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Menu Engineering', (string) MenuEngineeringRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'BRL') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Menu Engineering', (string) MenuEngineeringParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'BRL') . ' · live party rows')->color('primary'),            Stat::make('Money · Northdesk', (string) MenuEngineeringCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'BRL') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Sao Paulo', (string) MenuEngineeringCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'BRL') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Menu Engineering', (string) MenuEngineeringSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'BRL') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Northdesk', (string) MenuEngineeringDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'BRL') . ' · live diary rows')->color('primary'),
        ];
    }
}
