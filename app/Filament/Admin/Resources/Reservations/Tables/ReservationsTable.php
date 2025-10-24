<?php

namespace App\Filament\Admin\Resources\Reservations\Tables;

use App\Services\BookingFlowService;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Filament\Notifications\Notification;

class ReservationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('booking_reference')
                    ->label('Reference')
                    ->searchable()
                    ->copyable()
                    ->weight('bold'),

                TextColumn::make('guest.name')
                    ->label('Guest')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('location.name')
                    ->label('Location')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('guest_count')
                    ->label('Guests')
                    ->numeric()
                    ->sortable()
                    ->alignCenter(),

                TextColumn::make('start_date')
                    ->label('Check-in')
                    ->date('M d, Y')
                    ->sortable(),

                TextColumn::make('end_date')
                    ->label('Check-out')
                    ->date('M d, Y')
                    ->sortable(),

                TextColumn::make('total_amount')
                    ->label('Total')
                    ->money('IDR')
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'draft' => 'gray',
                        'pending' => 'warning',
                        'confirmed' => 'info',
                        'paid' => 'success',
                        'partial_paid' => 'warning',
                        'cancelled' => 'danger',
                        default => 'gray',
                    }),

                TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime('M d, Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime('M d, Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'draft' => 'Draft',
                        'pending' => 'Pending',
                        'confirmed' => 'Confirmed',
                        'paid' => 'Paid',
                        'partial_paid' => 'Partial Paid',
                        'cancelled' => 'Cancelled',
                    ]),

                SelectFilter::make('location')
                    ->relationship('location', 'name'),

                SelectFilter::make('guest')
                    ->relationship('guest', 'name'),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([
                ViewAction::make(),

                EditAction::make(),

                Action::make('confirm')
                    ->label('Confirm')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn ($record) => in_array($record->status, ['draft', 'pending']))
                    ->action(function ($record) {
                        $bookingFlowService = app(BookingFlowService::class);

                        try {
                            $payment = $bookingFlowService->confirmReservation($record);

                            Notification::make()
                                ->title('Reservation confirmed')
                                ->body("Payment created for {$record->booking_reference}")
                                ->success()
                                ->send();

                        } catch (\Exception $e) {
                            Notification::make()
                                ->title('Confirmation failed')
                                ->body($e->getMessage())
                                ->danger()
                                ->send();
                        }
                    }),

                Action::make('cancel')
                    ->label('Cancel')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn ($record) => !in_array($record->status, ['paid', 'cancelled']))
                    ->requiresConfirmation()
                    ->modalHeading('Cancel Reservation')
                    ->modalDescription('Are you sure you want to cancel this reservation? This action cannot be undone.')
                    ->modalSubmitActionLabel('Yes, cancel it')
                    ->action(function ($record) {
                        $bookingFlowService = app(BookingFlowService::class);

                        try {
                            $bookingFlowService->cancelReservation($record, 'Cancelled by admin');

                            Notification::make()
                                ->title('Reservation cancelled')
                                ->body("{$record->booking_reference} has been cancelled")
                                ->success()
                                ->send();

                        } catch (\Exception $e) {
                            Notification::make()
                                ->title('Cancellation failed')
                                ->body($e->getMessage())
                                ->danger()
                                ->send();
                        }
                    }),

                Action::make('send_confirmation')
                    ->label('Send Email')
                    ->icon('heroicon-o-envelope')
                    ->color('info')
                    ->visible(fn ($record) => $record->status === 'paid')
                    ->action(function ($record) {
                        $bookingFlowService = app(BookingFlowService::class);

                        try {
                            $bookingFlowService->sendConfirmationEmail($record);

                            Notification::make()
                                ->title('Confirmation email sent')
                                ->body("Email sent to {$record->guest->email}")
                                ->success()
                                ->send();

                        } catch (\Exception $e) {
                            Notification::make()
                                ->title('Email failed')
                                ->body($e->getMessage())
                                ->danger()
                                ->send();
                        }
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
