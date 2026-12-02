<?php

namespace App\Filament\DeskWidgets;

use App\Models\ApprovalFoodRecord;
use App\Models\ApprovalFoodParty;
use App\Models\ApprovalFoodCash;
use App\Models\ApprovalFoodCrew;
use App\Models\ApprovalFoodSupply;
use App\Models\ApprovalFoodDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Approval Food', (string) ApprovalFoodRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'COP') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Approval Food', (string) ApprovalFoodParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'COP') . ' · live party rows')->color('primary'),            Stat::make('Money · Vividdesk', (string) ApprovalFoodCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'COP') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Medellin', (string) ApprovalFoodCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'COP') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Approval Food', (string) ApprovalFoodSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'COP') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Vividdesk', (string) ApprovalFoodDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'COP') . ' · live diary rows')->color('primary'),
        ];
    }
}
