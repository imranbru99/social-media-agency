<?php

namespace App\Filament\DeskWidgets;

use App\Models\SocialMediaAgencyRecord;
use App\Models\SocialMediaAgencyParty;
use App\Models\SocialMediaAgencyCash;
use App\Models\SocialMediaAgencyCrew;
use App\Models\SocialMediaAgencySupply;
use App\Models\SocialMediaAgencyDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Social Media Agency', (string) SocialMediaAgencyRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'COP') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Social Media Agency', (string) SocialMediaAgencyParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'COP') . ' · live party rows')->color('primary'),            Stat::make('Money · Lumenfield', (string) SocialMediaAgencyCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'COP') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Medellin', (string) SocialMediaAgencyCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'COP') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Social Media Agency', (string) SocialMediaAgencySupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'COP') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Lumenfield', (string) SocialMediaAgencyDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'COP') . ' · live diary rows')->color('primary'),
        ];
    }
}
