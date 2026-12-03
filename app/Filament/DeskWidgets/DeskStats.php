<?php

namespace App\Filament\DeskWidgets;

use App\Models\MusicStudioBookingRecord;
use App\Models\MusicStudioBookingParty;
use App\Models\MusicStudioBookingCash;
use App\Models\MusicStudioBookingCrew;
use App\Models\MusicStudioBookingSupply;
use App\Models\MusicStudioBookingDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Music Studio Booking', (string) MusicStudioBookingRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'NGN') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Music Studio Booking', (string) MusicStudioBookingParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'NGN') . ' · live party rows')->color('primary'),            Stat::make('Money · Maplehall', (string) MusicStudioBookingCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'NGN') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Lagos', (string) MusicStudioBookingCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'NGN') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Music Studio Booking', (string) MusicStudioBookingSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'NGN') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Maplehall', (string) MusicStudioBookingDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'NGN') . ' · live diary rows')->color('primary'),
        ];
    }
}
