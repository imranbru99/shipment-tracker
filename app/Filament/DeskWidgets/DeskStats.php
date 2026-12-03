<?php

namespace App\Filament\DeskWidgets;

use App\Models\ShipmentTrackerRecord;
use App\Models\ShipmentTrackerParty;
use App\Models\ShipmentTrackerCash;
use App\Models\ShipmentTrackerCrew;
use App\Models\ShipmentTrackerSupply;
use App\Models\ShipmentTrackerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Shipment Tracker', (string) ShipmentTrackerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'THB') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Shipment Tracker', (string) ShipmentTrackerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'THB') . ' · live party rows')->color('primary'),            Stat::make('Money · Brightline', (string) ShipmentTrackerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'THB') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Bangkok', (string) ShipmentTrackerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'THB') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Shipment Tracker', (string) ShipmentTrackerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'THB') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Brightline', (string) ShipmentTrackerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'THB') . ' · live diary rows')->color('primary'),
        ];
    }
}
