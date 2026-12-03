<?php

namespace App\Filament\DeskWidgets;

use App\Models\ProfessionalControlPanelRecord;
use App\Models\ProfessionalControlPanelParty;
use App\Models\ProfessionalControlPanelCash;
use App\Models\ProfessionalControlPanelCrew;
use App\Models\ProfessionalControlPanelSupply;
use App\Models\ProfessionalControlPanelDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Professional Control Panel', (string) ProfessionalControlPanelRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'GHS') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Professional Control Panel', (string) ProfessionalControlPanelParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'GHS') . ' · live party rows')->color('primary'),            Stat::make('Money · Driftgate', (string) ProfessionalControlPanelCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'GHS') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Accra', (string) ProfessionalControlPanelCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'GHS') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Professional Control Panel', (string) ProfessionalControlPanelSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'GHS') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Driftgate', (string) ProfessionalControlPanelDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'GHS') . ' · live diary rows')->color('primary'),
        ];
    }
}
