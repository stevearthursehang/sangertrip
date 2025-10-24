<?php

namespace App\Filament\Admin\Resources\Reservations\Pages;

use App\Filament\Admin\Resources\Reservations\ReservationResource;
use App\Services\BookingFlowService;
use Filament\Resources\Pages\CreateRecord;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Model;

class CreateReservation extends CreateRecord
{
    protected static string $resource = ReservationResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $bookingFlowService = app(BookingFlowService::class);

        // Validate reservation data
        $validationErrors = $bookingFlowService->validateReservationData($data);
        if (!empty($validationErrors)) {
            throw new \Exception('Validation failed: ' . implode(', ', $validationErrors));
        }

        // Generate booking reference
        $data['booking_reference'] = $bookingFlowService->pricingService->generateBookingReference();

        // Set initial status
        $data['status'] = 'draft';

        // Calculate total amount
        $data['total_amount'] = $data['calculated_total'] ?? 0;

        return $data;
    }

    protected function afterCreate(): void
    {
        $reservation = $this->record;
        $data = $this->form->getState();

        $bookingFlowService = app(BookingFlowService::class);

        try {
            // Add guide if selected
            if (!empty($data['guide_id'])) {
                $guideServices = $data['guide_services'] ?? [];
                $bookingFlowService->addGuideToReservation($reservation, $data['guide_id'], $guideServices);
            }

            // Add hotel bookings
            if (!empty($data['hotel_bookings'])) {
                foreach ($data['hotel_bookings'] as $booking) {
                    if (!empty($booking['room_type_id']) && !empty($booking['check_in']) && !empty($booking['check_out'])) {
                        $bookingFlowService->addHotelToReservation(
                            $reservation,
                            $booking['room_type_id'],
                            $booking['check_in'],
                            $booking['check_out']
                        );
                    }
                }
            }

            // Add porters
            if (!empty($data['porter_ids'])) {
                foreach ($data['porter_ids'] as $porterId) {
                    $bookingFlowService->addPorterToReservation($reservation, $porterId);
                }
            }

            // Add boat
            if (!empty($data['boat_id'])) {
                $bookingFlowService->addBoatToReservation($reservation, $data['boat_id']);
            }

            // Update final total
            $bookingFlowService->updateReservationTotal($reservation);

            Notification::make()
                ->title('Reservation created successfully')
                ->body("Booking reference: {$reservation->booking_reference}")
                ->success()
                ->send();

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error creating reservation services', [
                'reservation_id' => $reservation->id,
                'error' => $e->getMessage()
            ]);

            Notification::make()
                ->title('Reservation created but services failed')
                ->body('Please check and add services manually')
                ->warning()
                ->send();
        }
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('view', ['record' => $this->record]);
    }
}
