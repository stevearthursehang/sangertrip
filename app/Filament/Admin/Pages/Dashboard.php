<?php

namespace App\Filament\Admin\Pages;

use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Reservation;
use App\Models\Payment;
use App\Models\User;
use App\Models\Location;
use App\Models\Guide;
use App\Models\Hotel;
use App\Models\Boat;
use App\Models\MediaGallery;
use Illuminate\Support\Facades\DB;

class Dashboard extends BaseDashboard
{
    public function getWidgets(): array
    {
        $widgets = [
            \App\Filament\Admin\Widgets\StatsOverview::class,
            \App\Filament\Admin\Widgets\RecentReservations::class,
        ];

        // Add activity log widget for super admin
        $user = auth()->user();
        if ($user && $user->isSuperAdmin()) {
            $widgets[] = \App\Filament\Admin\Widgets\ActivityLogWidget::class;
        }

        return $widgets;
    }

    public function getColumns(): int | array
    {
        return 2;
    }

    public function getStats(): array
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

                Stat::make('Active Guides', Guide::where('is_available', true)->count())
                    ->description('Available licensed guides')
                    ->descriptionIcon('heroicon-m-user-group')
                    ->color('success'),

                Stat::make('Available Hotels', Hotel::count())
                    ->description('Hotel accommodations')
                    ->descriptionIcon('heroicon-m-building-office')
                    ->color('blue'),

                Stat::make('Available Boats', Boat::count())
                    ->description('Boat services')
                    ->descriptionIcon('heroicon-m-boat')
                    ->color('cyan'),
            ]);
        }

        return $stats;
    }

    public function getHeaderActions(): array
    {
        return [
            // Add any header actions if needed
        ];
    }
}
