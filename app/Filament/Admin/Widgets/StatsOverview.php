<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Reservation;
use App\Models\Payment;
use App\Models\User;
use App\Models\Location;
use App\Models\Guide;
use App\Models\Hotel;
use App\Models\Boat;
use App\Models\MediaGallery;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $user = auth()->user();

        // Base stats for all users
        $stats = [
            Stat::make('Total Reservations', Reservation::count())
                ->description('Total booking reservations')
                ->descriptionIcon('heroicon-m-calendar-days')
                ->color('primary'),

            Stat::make('Total Revenue', 'Rp ' . number_format(Payment::where('status', 'paid')->sum('amount'), 0, ',', '.'))
                ->description('Total paid payments')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success'),

            Stat::make('Active Users', User::where('email_verified_at', '!=', null)->count())
                ->description('Verified users')
                ->descriptionIcon('heroicon-m-users')
                ->color('info'),

            Stat::make('Media Gallery', MediaGallery::count())
                ->description('Total media items')
                ->descriptionIcon('heroicon-m-photo')
                ->color('warning'),
        ];

        // Additional stats for super admin
        if ($user && $user->isSuperAdmin()) {
            $stats = array_merge($stats, [
                Stat::make('Total Locations', Location::count())
                    ->description('Available destinations')
                    ->descriptionIcon('heroicon-m-map-pin')
                    ->color('gray'),

                Stat::make('Active Guides', Guide::where('is_verified', true)->count())
                    ->description('Verified licensed guides')
                    ->descriptionIcon('heroicon-m-user-group')
                    ->color('success'),

                Stat::make('Available Hotels', Hotel::count())
                    ->description('Hotel accommodations')
                    ->descriptionIcon('heroicon-m-building-office')
                    ->color('blue'),

                Stat::make('Available Boats', Boat::count())
                    ->description('Boat services')
                    ->color('cyan'),
            ]);
        }

        return $stats;
    }
}
