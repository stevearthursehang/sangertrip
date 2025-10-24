<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Reservation;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Filament\Tables\Actions\Action;
use Illuminate\Database\Eloquent\Builder;

class RecentReservations extends BaseWidget
{
    protected int | string | array $columnSpan = 'full';

    protected static ?string $heading = 'Recent Reservations';

    public function table(Table $table): Table
    {
        $user = auth()->user();

        $query = Reservation::query()
            ->with(['user', 'location', 'reservationGuides.guide', 'reservationBoats.boat', 'hotelBookings.hotel', 'reservationPorters.porter'])
            ->latest()
            ->limit(10);

        // Filter based on user role
        if ($user && $user->isAdmin()) {
            // Admin can see all reservations
        } elseif ($user && $user->isHotelAdmin()) {
            // Hotel admin can only see reservations with their hotel bookings
            $query->whereHas('hotelBookings', function (Builder $q) use ($user) {
                $q->where('hotel_id', $user->hotelAdmin->hotel_id);
            });
        }

        return $table
            ->query($query)
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('booking_reference')
                    ->label('Booking Ref')
                    ->searchable()
                    ->copyable(),

                Tables\Columns\TextColumn::make('user.name')
                    ->label('Customer')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('location.name')
                    ->label('Destination')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('start_date')
                    ->date('d/m/Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('end_date')
                    ->date('d/m/Y')
                    ->sortable(),

                Tables\Columns\BadgeColumn::make('status')
                    ->colors([
                        'warning' => 'pending',
                        'success' => 'confirmed',
                        'danger' => 'cancelled',
                        'info' => 'completed',
                    ])
                    ->sortable(),

                Tables\Columns\TextColumn::make('total_amount')
                    ->money('IDR')
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->actions([])
            ->defaultSort('created_at', 'desc')
            ->striped();
    }
}
