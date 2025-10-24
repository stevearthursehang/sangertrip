@extends('layouts.app')

@section('title', 'Booking Step 4 - Review & Payment')

@section('content')
<div class="min-h-screen bg-gray-50 py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Progress Bar -->
        <div class="mb-8">
            <div class="flex items-center justify-center">
                <div class="flex items-center space-x-4">
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-green-600 text-white rounded-full flex items-center justify-center text-sm font-medium">✓</div>
                        <span class="ml-2 text-sm font-medium text-green-600">Location & Dates</span>
                    </div>
                    <div class="w-16 h-px bg-green-600"></div>
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-green-600 text-white rounded-full flex items-center justify-center text-sm font-medium">✓</div>
                        <span class="ml-2 text-sm font-medium text-green-600">Personal Info</span>
                    </div>
                    <div class="w-16 h-px bg-green-600"></div>
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-green-600 text-white rounded-full flex items-center justify-center text-sm font-medium">✓</div>
                        <span class="ml-2 text-sm font-medium text-green-600">Services</span>
                    </div>
                    <div class="w-16 h-px bg-blue-600"></div>
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center text-sm font-medium">4</div>
                        <span class="ml-2 text-sm font-medium text-blue-600">Review & Pay</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Booking Summary -->
        <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Booking Summary</h2>

            <!-- Trip Details -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <h3 class="text-lg font-medium text-gray-900 mb-3">Trip Information</h3>
                    <div class="space-y-2 text-sm">
                        <p><strong>Location:</strong> {{ $bookingData['location']->name }}</p>
                        <p><strong>Start Date:</strong> {{ \Carbon\Carbon::parse($bookingData['start_date'])->format('M d, Y') }}</p>
                        <p><strong>End Date:</strong> {{ \Carbon\Carbon::parse($bookingData['end_date'])->format('M d, Y') }}</p>
                        <p><strong>Guests:</strong> {{ $bookingData['guest_count'] }}</p>
                    </div>
                </div>

                <div>
                    <h3 class="text-lg font-medium text-gray-900 mb-3">Guest Information</h3>
                    <div class="space-y-2 text-sm">
                        <p><strong>Name:</strong> {{ session('booking.name') }}</p>
                        <p><strong>Email:</strong> {{ session('booking.email') }}</p>
                        <p><strong>Phone:</strong> {{ session('booking.phone') }}</p>
                        <p><strong>Emergency Contact:</strong> {{ session('booking.emergency_contact_name') }} ({{ session('booking.emergency_contact_phone') }})</p>
                    </div>
                </div>
            </div>

            <!-- Services Selected -->
            <div class="border-t pt-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Selected Services</h3>

                <div class="space-y-4">
                    <!-- Guide -->
                    @if($bookingData['guide'])
                    <div class="flex justify-between items-center p-4 bg-blue-50 rounded-lg">
                        <div>
                            <p class="font-medium text-gray-900">Guide: {{ $bookingData['guide']->name }}</p>
                            <p class="text-sm text-gray-600">License: {{ $bookingData['guide']->license_number }}</p>
                        </div>
                        <p class="font-medium text-gray-900">Rp {{ number_format($bookingData['guide']->base_price, 0, ',', '.') }}/day</p>
                    </div>
                    @endif

                    <!-- Hotel Bookings -->
                    @if($bookingData['hotel_bookings'])
                        @foreach($bookingData['hotel_bookings'] as $hotelBooking)
                        <div class="flex justify-between items-center p-4 bg-green-50 rounded-lg">
                            <div>
                                <p class="font-medium text-gray-900">Hotel: {{ $hotelBooking['room_type']->hotel->name }}</p>
                                <p class="text-sm text-gray-600">{{ $hotelBooking['room_type']->name }}</p>
                                <p class="text-sm text-gray-600">
                                    {{ \Carbon\Carbon::parse($hotelBooking['check_in'])->format('M d') }} - {{ \Carbon\Carbon::parse($hotelBooking['check_out'])->format('M d, Y') }}
                                </p>
                            </div>
                            <p class="font-medium text-gray-900">Calculated on checkout</p>
                        </div>
                        @endforeach
                    @endif

                    <!-- Boat -->
                    @if($bookingData['boat'])
                    <div class="flex justify-between items-center p-4 bg-purple-50 rounded-lg">
                        <div>
                            <p class="font-medium text-gray-900">Boat: {{ $bookingData['boat']->name }}</p>
                            <p class="text-sm text-gray-600">Capacity: {{ $bookingData['boat']->capacity }} guests</p>
                        </div>
                        <p class="font-medium text-gray-900">Rp {{ number_format($bookingData['boat']->price, 0, ',', '.') }}</p>
                    </div>
                    @endif

                    <!-- Porters -->
                    @if($bookingData['porters']->count() > 0)
                        @foreach($bookingData['porters'] as $porter)
                        <div class="flex justify-between items-center p-4 bg-orange-50 rounded-lg">
                            <div>
                                <p class="font-medium text-gray-900">Porter: {{ $porter->name }}</p>
                            </div>
                            <p class="font-medium text-gray-900">Rp {{ number_format($porter->price, 0, ',', '.') }}</p>
                        </div>
                        @endforeach
                    @endif
                </div>
            </div>

            <!-- Total -->
            <div class="border-t pt-6 mt-6">
                <div class="flex justify-between items-center">
                    <span class="text-xl font-bold text-gray-900">Total Amount:</span>
                    <span class="text-2xl font-bold text-blue-600">Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <!-- Payment Form -->
        <div class="bg-white rounded-lg shadow-lg p-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Payment Information</h2>

            <div class="bg-yellow-50 border border-yellow-200 rounded-md p-4 mb-6">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-yellow-800">Payment Notice</h3>
                        <div class="mt-2 text-sm text-yellow-700">
                            <p>You will be redirected to Midtrans secure payment gateway to complete your booking. Your booking will be confirmed once payment is successful.</p>
                        </div>
                    </div>
                </div>
            </div>

            <form action="{{ route('booking.process.payment') }}" method="POST">
                @csrf
                <input type="hidden" name="payment_method" value="midtrans">

                <!-- Terms and Conditions -->
                <div class="mb-6">
                    <label class="flex items-start">
                        <input type="checkbox" id="terms" required class="mt-1 mr-3 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        <span class="text-sm text-gray-700">
                            I agree to the <a href="#" class="text-blue-600 hover:text-blue-800">Terms and Conditions</a> and
                            <a href="#" class="text-blue-600 hover:text-blue-800">Privacy Policy</a>. I understand that this booking is subject to availability and weather conditions.
                        </span>
                    </label>
                </div>

                <!-- Navigation -->
                <div class="flex justify-between">
                    <a href="{{ route('booking.step3') }}"
                       class="px-6 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        ← Back
                    </a>
                    <button type="submit" id="pay-button"
                            class="px-6 py-2 bg-green-600 border border-transparent rounded-md text-white hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 disabled:opacity-50 disabled:cursor-not-allowed">
                        Proceed to Payment
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const termsCheckbox = document.getElementById('terms');
    const payButton = document.getElementById('pay-button');

    // Enable/disable pay button based on terms acceptance
    termsCheckbox.addEventListener('change', function() {
        payButton.disabled = !this.checked;
    });

    // Initially disable pay button
    payButton.disabled = true;
});
</script>
@endsection
