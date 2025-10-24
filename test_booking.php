<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Services\ReservationPricingService;
use App\Services\BookingFlowService;
use App\Models\Location;
use App\Models\User;

echo "=== Testing Booking Flow Services ===\n\n";

// Test ReservationPricingService
echo "1. Testing ReservationPricingService...\n";
$pricingService = new ReservationPricingService();

// Get first location
$location = Location::first();
if ($location) {
    echo "Location: {$location->name} (ID: {$location->id})\n";

    // Create a mock reservation for testing
    $reservation = new \App\Models\Reservation([
        'location_id' => $location->id,
        'start_date' => '2025-01-20',
        'end_date' => '2025-01-25',
        'guest_count' => 2
    ]);

    // Test available guides
    $availableGuides = $pricingService->getAvailableGuides($reservation);
    echo "Available guides: " . count($availableGuides) . "\n";

    // Test available hotels
    $availableHotels = $pricingService->getAvailableHotels($reservation);
    echo "Available hotels: " . count($availableHotels) . "\n";

    // Test available porters
    $availablePorters = $pricingService->getAvailablePorters($reservation);
    echo "Available porters: " . count($availablePorters) . "\n";

    // Test available boats
    $availableBoats = $pricingService->getAvailableBoats($reservation);
    echo "Available boats: " . count($availableBoats) . "\n";

    // Test pricing calculation
    $total = $pricingService->calculateTotal($reservation, [], [], [], []);
    echo "Base total for 2 guests: Rp " . number_format($total, 0, ',', '.') . "\n";
} else {
    echo "No locations found in database\n";
}

echo "\n2. Testing BookingFlowService...\n";
$paymentService = new \App\Services\MidtransPaymentService();
$bookingService = new BookingFlowService($pricingService, $paymentService);

// Test booking reference generation
$reference = $pricingService->generateBookingReference();
echo "Generated booking reference: {$reference}\n";

// Test guest creation
$guestData = [
    'name' => 'Test Guest',
    'email' => 'test@example.com',
    'phone' => '08123456789'
];

$guest = $bookingService->createOrFindGuest($guestData);
echo "Guest created/found: {$guest->name} (ID: {$guest->id})\n";

echo "\n=== Testing Complete ===\n";
