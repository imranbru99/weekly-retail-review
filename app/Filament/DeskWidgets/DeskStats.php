<?php

namespace App\Filament\DeskWidgets;

use App\Models\WeeklyRetailReviewRecord;
use App\Models\WeeklyRetailReviewParty;
use App\Models\WeeklyRetailReviewCash;
use App\Models\WeeklyRetailReviewCrew;
use App\Models\WeeklyRetailReviewSupply;
use App\Models\WeeklyRetailReviewDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Weekly Retail Review', (string) WeeklyRetailReviewRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'NOK') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Weekly Retail Review', (string) WeeklyRetailReviewParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'NOK') . ' · live party rows')->color('primary'),            Stat::make('Money · Civicworks', (string) WeeklyRetailReviewCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'NOK') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Oslo', (string) WeeklyRetailReviewCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'NOK') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Weekly Retail Review', (string) WeeklyRetailReviewSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'NOK') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Civicworks', (string) WeeklyRetailReviewDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'NOK') . ' · live diary rows')->color('primary'),
        ];
    }
}
