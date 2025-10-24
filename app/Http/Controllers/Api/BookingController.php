<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\BookingService;
use App\Services\PaymentService;
use App\Services\PdfService;
use App\Mail\BookingConfirmation;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class BookingController extends Controller
{
    protected BookingService $bookingService;
    protected PaymentService $paymentService;
    protected PdfService $pdfService;

    public function __construct(
        BookingService $bookingService,
        PaymentService $paymentService,
        PdfService $pdfService
    ) {
        $this->bookingService = $bookingService;
        $this->paymentService = $paymentService;
        $this->pdfService = $pdfService;
    }

    /**
     * Create a new booking
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'guest_id' => 'required|exists:users,id',
            'location_id' => 'required|exists:locations,id',
            'guest_count' => 'required|integer|min:1',
            'start_date' => 'required|date|after:today',
            'end_date' => 'required|date|after:start_date',
            'guides' => 'nullable|array',
            'guides.*' => 'exists:guides,id',
            'hotel_bookings' => 'nullable|array',
            'porters' => 'nullable|array',
            'boats' => 'nullable|array',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            // Create booking
            $reservation = $this->bookingService->createBooking($request->all());

            // Generate PDF
            $pdfPath = $this->pdfService->generateBookingPdf($reservation);

            // Send confirmation email
            Mail::to($reservation->guest->email)
                ->send(new BookingConfirmation($reservation, $pdfPath));

            return response()->json([
                'success' => true,
                'message' => 'Booking created successfully',
                'data' => [
                    'reservation' => $reservation,
                    'booking_reference' => $reservation->booking_reference,
                ],
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create booking: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get booking details
     */
    public function show($bookingReference)
    {
        $reservation = Reservation::where('booking_reference', $bookingReference)
            ->with([
                'guest',
                'location',
                'reservationGuides.guide.user',
                'hotelBookings.hotel',
                'reservationPorters.porter',
                'reservationBoats.boat',
                'payments'
            ])
            ->first();

        if (!$reservation) {
            return response()->json([
                'success' => false,
                'message' => 'Booking not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $reservation,
        ]);
    }

    /**
     * Check availability
     */
    public function checkAvailability(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'location_id' => 'required|exists:locations,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'guide_id' => 'nullable|exists:guides,id',
            'hotel_id' => 'nullable|exists:hotels,id',
            'boat_id' => 'nullable|exists:boats,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $availability = [];

        // Check guide availability
        if ($request->guide_id) {
            $availability['guide'] = $this->bookingService->checkGuideAvailability(
                $request->guide_id,
                \Carbon\Carbon::parse($request->start_date),
                \Carbon\Carbon::parse($request->end_date)
            );
        }

        // Check hotel availability
        if ($request->hotel_id) {
            $availability['hotel'] = $this->bookingService->checkHotelAvailability(
                $request->hotel_id,
                \Carbon\Carbon::parse($request->start_date),
                \Carbon\Carbon::parse($request->end_date),
                $request->rooms_needed ?? 1
            );
        }

        // Check boat availability
        if ($request->boat_id) {
            $availability['boat'] = $this->bookingService->checkBoatAvailability(
                $request->boat_id,
                \Carbon\Carbon::parse($request->start_date),
                \Carbon\Carbon::parse($request->end_date)
            );
        }

        return response()->json([
            'success' => true,
            'data' => $availability,
        ]);
    }

    /**
     * Get available guides for location
     */
    public function getAvailableGuides(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'location_id' => 'required|exists:locations,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $guides = $this->bookingService->getAvailableGuides(
            $request->location_id,
            \Carbon\Carbon::parse($request->start_date),
            \Carbon\Carbon::parse($request->end_date)
        );

        return response()->json([
            'success' => true,
            'data' => $guides,
        ]);
    }

    /**
     * Cancel booking
     */
    public function cancel(Request $request, $bookingReference)
    {
        $reservation = Reservation::where('booking_reference', $bookingReference)->first();

        if (!$reservation) {
            return response()->json([
                'success' => false,
                'message' => 'Booking not found',
            ], 404);
        }

        try {
            $this->bookingService->cancelReservation(
                $reservation,
                $request->input('reason')
            );

            return response()->json([
                'success' => true,
                'message' => 'Booking cancelled successfully',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to cancel booking: ' . $e->getMessage(),
            ], 500);
        }
    }
}