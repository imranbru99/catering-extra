<?php

namespace App\Filament\DeskWidgets;

use App\Models\CateringExtraRecord;
use App\Models\CateringExtraParty;
use App\Models\CateringExtraCash;
use App\Models\CateringExtraCrew;
use App\Models\CateringExtraSupply;
use App\Models\CateringExtraDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Catering Extra', (string) CateringExtraRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'BRL') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Catering Extra', (string) CateringExtraParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'BRL') . ' · live party rows')->color('primary'),            Stat::make('Money · Grovehall', (string) CateringExtraCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'BRL') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Sao Paulo', (string) CateringExtraCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'BRL') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Catering Extra', (string) CateringExtraSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'BRL') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Grovehall', (string) CateringExtraDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'BRL') . ' · live diary rows')->color('primary'),
        ];
    }
}
