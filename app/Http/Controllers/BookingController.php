<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Models\Guide;
use App\Models\Hotel;
use App\Models\Boat;
use App\Models\Porter;
use App\Models\Reservation;
use App\Models\Payment;
use App\Services\ReservationPricingService;
use App\Services\MidtransPaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    protected $pricingService;
    protected $midtransService;

    public function __construct(ReservationPricingService $pricingService, MidtransPaymentService $midtransService)
    {
        $this->pricingService = $pricingService;
        $this->midtransService = $midtransService;
    }

    /**
     * Show the booking wizard step 1: Location & Dates
     */
    public function step1(Request $request)
    {
        $locations = Location::where('is_active', true)->get();

        return view('booking.step1', compact('locations'));
    }

    /**
     * Process step 1 and redirect to step 2
     */
    public function processStep1(Request $request)
    {
        $request->validate([
            'location_id' => 'required|exists:locations,id',
            'start_date' => 'required|date|after:today',
            'end_date' => 'required|date|after:start_date',
            'guest_count' => 'required|integer|min:1|max:20',
        ]);

        // Store booking data in session
        session([
            'booking.location_id' => $request->location_id,
            'booking.start_date' => $request->start_date,
            'booking.end_date' => $request->end_date,
            'booking.guest_count' => $request->guest_count,
        ]);

        return redirect()->route('booking.step2');
    }

    /**
     * Show the booking wizard step 2: Personal Information
     */
    public function step2()
    {
        // Check if step 1 is completed
        if (!session()->has('booking.location_id')) {
            return redirect()->route('booking.step1');
        }

        return view('booking.step2');
    }

    /**
     * Process step 2 and redirect to step 3
     */
    public function processStep2(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'emergency_contact_name' => 'required|string|max:255',
            'emergency_contact_phone' => 'required|string|max:20',
            'health_certificate' => 'required|file|mimes:pdf|max:5120', // 5MB max
        ]);

        // Store health certificate
        $healthCertificatePath = $request->file('health_certificate')->store('health-certificates', 'public');

        // Store personal data in session
        session([
            'booking.name' => $request->name,
            'booking.email' => $request->email,
            'booking.phone' => $request->phone,
            'booking.emergency_contact_name' => $request->emergency_contact_name,
            'booking.emergency_contact_phone' => $request->emergency_contact_phone,
            'booking.health_certificate_path' => $healthCertificatePath,
        ]);

        return redirect()->route('booking.step3');
    }

    /**
     * Show the booking wizard step 3: Services Selection
     */
    public function step3()
    {
        // Check if previous steps are completed
        if (!session()->has(['booking.location_id', 'booking.name'])) {
            return redirect()->route('booking.step1');
        }

        $locationId = session('booking.location_id');
        $guestCount = session('booking.guest_count');

        // Get available services
        $guides = Guide::where('is_verified', true)
            ->where('max_guests', '>=', $guestCount)
            ->get();

        $hotels = Hotel::where('location_id', $locationId)
            ->where('is_verified', true)
            ->with('roomTypes')
            ->get();

        $boats = Boat::where('is_verified', true)
            ->where('capacity', '>=', $guestCount)
            ->get();

        $porters = Porter::all();

        return view('booking.step3', compact('guides', 'hotels', 'boats', 'porters'));
    }

    /**
     * Process step 3 and redirect to step 4
     */
    public function processStep3(Request $request)
    {
        $request->validate([
            'guide_id' => 'nullable|exists:guides,id',
            'guide_services' => 'nullable|array',
            'guide_services.*' => 'exists:guide_services,id',
            'hotel_bookings' => 'nullable|array',
            'boat_id' => 'nullable|exists:boats,id',
            'porter_ids' => 'nullable|array',
            'porter_ids.*' => 'exists:porters,id',
        ]);

        // Store services in session
        session([
            'booking.guide_id' => $request->guide_id,
            'booking.guide_services' => $request->guide_services ?? [],
            'booking.hotel_bookings' => $request->hotel_bookings ?? [],
            'booking.boat_id' => $request->boat_id,
            'booking.porter_ids' => $request->porter_ids ?? [],
        ]);

        return redirect()->route('booking.step4');
    }

    /**
     * Show the booking wizard step 4: Review & Payment
     */
    public function step4()
    {
        // Check if all steps are completed
        if (!session()->has(['booking.location_id', 'booking.name', 'booking.guide_id'])) {
            return redirect()->route('booking.step1');
        }

        // Calculate total price
        $total = $this->calculateTotal();

        // Get booking summary data
        $bookingData = $this->getBookingSummary();

        return view('booking.step4', compact('total', 'bookingData'));
    }

    /**
     * Process payment and create reservation
     */
    public function processPayment(Request $request)
    {
        $request->validate([
            'payment_method' => 'required|in:midtrans',
        ]);

        DB::beginTransaction();
        try {
            // Create or get guest user
            $guest = $this->createOrGetGuest();

            // Create reservation
            $reservation = $this->createReservation($guest);

            // Create payment record
            $payment = $this->createPayment($reservation);

            // Initialize Midtrans payment
            $midtransResponse = $this->midtransService->createTransaction($payment);

            DB::commit();

            // Clear session
            session()->forget('booking');

            // Redirect to Midtrans payment page
            return redirect($midtransResponse['redirect_url']);

        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => 'Failed to process booking: ' . $e->getMessage()]);
        }
    }

    /**
     * Show booking confirmation
     */
    public function confirmation($bookingReference)
    {
        $reservation = Reservation::where('booking_reference', $bookingReference)
            ->with(['guest', 'location', 'guide', 'boat', 'porters', 'hotelBookings.roomType.hotel'])
            ->firstOrFail();

        return view('booking.confirmation', compact('reservation'));
    }

    /**
     * Calculate total booking price
     */
    private function calculateTotal()
    {
        $booking = session('booking');
        return $this->pricingService->calculateTotal($booking);
    }

    /**
     * Get booking summary data
     */
    private function getBookingSummary()
    {
        $booking = session('booking');

        return [
            'location' => Location::find($booking['location_id']),
            'start_date' => $booking['start_date'],
            'end_date' => $booking['end_date'],
            'guest_count' => $booking['guest_count'],
            'guide' => $booking['guide_id'] ? Guide::find($booking['guide_id']) : null,
            'boat' => $booking['boat_id'] ? Boat::find($booking['boat_id']) : null,
            'porters' => Porter::whereIn('id', $booking['porter_ids'] ?? [])->get(),
            'hotel_bookings' => $this->getHotelBookingsData($booking['hotel_bookings'] ?? []),
        ];
    }

    /**
     * Get hotel bookings data
     */
    private function getHotelBookingsData($hotelBookings)
    {
        $data = [];
        foreach ($hotelBookings as $booking) {
            if (isset($booking['room_type_id'])) {
                $roomType = \App\Models\HotelRoomType::with('hotel')->find($booking['room_type_id']);
                if ($roomType) {
                    $data[] = [
                        'room_type' => $roomType,
                        'check_in' => $booking['check_in'] ?? null,
                        'check_out' => $booking['check_out'] ?? null,
                    ];
                }
            }
        }
        return $data;
    }

    /**
     * Create or get guest user
     */
    private function createOrGetGuest()
    {
        $booking = session('booking');

        return \App\Models\User::firstOrCreate(
            ['email' => $booking['email']],
            [
                'name' => $booking['name'],
                'phone' => $booking['phone'],
                'role' => 'guest',
                'password' => bcrypt(Str::random(12)), // Random password
                'health_certificate_path' => $booking['health_certificate_path'],
            ]
        );
    }

    /**
     * Create reservation
     */
    private function createReservation($guest)
    {
        $booking = session('booking');

        return Reservation::create([
            'booking_reference' => 'BK-' . strtoupper(Str::random(8)),
            'guest_id' => $guest->id,
            'location_id' => $booking['location_id'],
            'start_date' => $booking['start_date'],
            'end_date' => $booking['end_date'],
            'guest_count' => $booking['guest_count'],
            'guide_id' => $booking['guide_id'],
            'boat_id' => $booking['boat_id'],
            'total_amount' => $this->calculateTotal(),
            'status' => 'pending_payment',
            'emergency_contact_name' => $booking['emergency_contact_name'],
            'emergency_contact_phone' => $booking['emergency_contact_phone'],
        ]);
    }

    /**
     * Create payment record
     */
    private function createPayment($reservation)
    {
        return Payment::create([
            'reservation_id' => $reservation->id,
            'amount' => $reservation->total_amount,
            'payment_method' => 'midtrans',
            'status' => 'pending',
            'reference' => 'PAY-' . strtoupper(Str::random(10)),
        ]);
    }
}
