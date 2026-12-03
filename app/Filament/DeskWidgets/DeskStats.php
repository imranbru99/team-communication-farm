<?php

namespace App\Filament\DeskWidgets;

use App\Models\TeamCommunicationFarmRecord;
use App\Models\TeamCommunicationFarmParty;
use App\Models\TeamCommunicationFarmCash;
use App\Models\TeamCommunicationFarmCrew;
use App\Models\TeamCommunicationFarmSupply;
use App\Models\TeamCommunicationFarmDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Team Communication Farm', (string) TeamCommunicationFarmRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Team Communication Farm', (string) TeamCommunicationFarmParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live party rows')->color('primary'),            Stat::make('Money · Kindredpost', (string) TeamCommunicationFarmCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Amsterdam', (string) TeamCommunicationFarmCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Team Communication Farm', (string) TeamCommunicationFarmSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Kindredpost', (string) TeamCommunicationFarmDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live diary rows')->color('primary'),
        ];
    }
}
