@extends('layouts.app')

@section('title', 'Booking Step 3 - Select Services')

@section('content')
<div class="min-h-screen bg-gray-50 py-12">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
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
                    <div class="w-16 h-px bg-blue-600"></div>
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center text-sm font-medium">3</div>
                        <span class="ml-2 text-sm font-medium text-blue-600">Services</span>
                    </div>
                    <div class="w-16 h-px bg-gray-300"></div>
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-gray-300 text-gray-600 rounded-full flex items-center justify-center text-sm font-medium">4</div>
                        <span class="ml-2 text-sm text-gray-600">Review & Pay</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form -->
        <form action="{{ route('booking.process.step3') }}" method="POST" class="space-y-8">
            @csrf

            <!-- Guide Selection -->
            <div class="bg-white rounded-lg shadow-lg p-8">
                <h3 class="text-xl font-bold text-gray-900 mb-6">Guide Service</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div class="border border-gray-200 rounded-lg p-4">
                        <div class="flex items-center mb-3">
                            <input type="radio" name="guide_id" value="" id="no-guide" class="mr-3" checked>
                            <label for="no-guide" class="text-lg font-medium text-gray-900">No Guide</label>
                        </div>
                        <p class="text-gray-600 text-sm">I will organize my own guide</p>
                    </div>

                    @foreach($guides as $guide)
                    <div class="border border-gray-200 rounded-lg p-4 hover:border-blue-300 transition-colors">
                        <div class="flex items-center mb-3">
                            <input type="radio" name="guide_id" value="{{ $guide->id }}" id="guide-{{ $guide->id }}" class="mr-3">
                            <label for="guide-{{ $guide->id }}" class="text-lg font-medium text-gray-900">{{ $guide->name }}</label>
                        </div>
                        <div class="space-y-2 text-sm text-gray-600">
                            <p><strong>License:</strong> {{ $guide->license_number }}</p>
                            <p><strong>Max Guests:</strong> {{ $guide->max_guests }}</p>
                            <p><strong>Price:</strong> Rp {{ number_format($guide->base_price, 0, ',', '.') }}/day</p>
                            <p><strong>Experience:</strong> {{ $guide->experience_years }} years</p>
                        </div>

                        @if($guide->guideServices->count() > 0)
                        <div class="mt-4">
                            <p class="text-sm font-medium text-gray-700 mb-2">Additional Services:</p>
                            <div class="space-y-2">
                                @foreach($guide->guideServices as $service)
                                <label class="flex items-center">
                                    <input type="checkbox" name="guide_services[]" value="{{ $service->id }}"
                                           class="mr-2 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                    <span class="text-sm">{{ $service->name }} - Rp {{ number_format($service->price, 0, ',', '.') }}</span>
                                </label>
                                @endforeach
                            </div>
                        </div>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Hotel Selection -->
            <div class="bg-white rounded-lg shadow-lg p-8">
                <h3 class="text-xl font-bold text-gray-900 mb-6">Hotel Accommodation (Optional)</h3>

                @if($hotels->count() > 0)
                    <div class="space-y-6" id="hotel-bookings">
                        <!-- Dynamic hotel booking forms will be added here -->
                    </div>

                    <button type="button" id="add-hotel-booking"
                            class="mt-4 px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500">
                        + Add Hotel Booking
                    </button>
                @else
                    <p class="text-gray-600">No hotels available for this location.</p>
                @endif
            </div>

            <!-- Transportation -->
            <div class="bg-white rounded-lg shadow-lg p-8">
                <h3 class="text-xl font-bold text-gray-900 mb-6">Transportation (Optional)</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Boat Selection -->
                    <div>
                        <h4 class="text-lg font-medium text-gray-900 mb-4">Boat Service</h4>
                        <div class="space-y-3">
                            <div class="flex items-center">
                                <input type="radio" name="boat_id" value="" id="no-boat" class="mr-3" checked>
                                <label for="no-boat" class="text-gray-900">No boat needed</label>
                            </div>
                            @foreach($boats as $boat)
                            <div class="flex items-center">
                                <input type="radio" name="boat_id" value="{{ $boat->id }}" id="boat-{{ $boat->id }}" class="mr-3">
                                <label for="boat-{{ $boat->id }}" class="text-gray-900">
                                    {{ $boat->name }} (Capacity: {{ $boat->capacity }}) - Rp {{ number_format($boat->price, 0, ',', '.') }}
                                </label>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Porter Selection -->
                    <div>
                        <h4 class="text-lg font-medium text-gray-900 mb-4">Porter Service</h4>
                        <p class="text-sm text-gray-600 mb-4">Required if you have more than 4 guests</p>
                        <div class="space-y-3">
                            @foreach($porters as $porter)
                            <div class="flex items-center">
                                <input type="checkbox" name="porter_ids[]" value="{{ $porter->id }}" id="porter-{{ $porter->id }}" class="mr-3">
                                <label for="porter-{{ $porter->id }}" class="text-gray-900">
                                    {{ $porter->name }} - Rp {{ number_format($porter->price, 0, ',', '.') }}
                                </label>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <!-- Navigation -->
            <div class="flex justify-between">
                <a href="{{ route('booking.step2') }}"
                   class="px-6 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    ← Back
                </a>
                <button type="submit"
                        class="px-6 py-2 bg-blue-600 border border-transparent rounded-md text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Next: Review & Payment
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Hotel Booking Template -->
<script type="text/template" id="hotel-booking-template">
    <div class="hotel-booking-item border border-gray-200 rounded-lg p-6">
        <div class="flex justify-between items-center mb-4">
            <h4 class="text-lg font-medium text-gray-900">Hotel Booking</h4>
            <button type="button" class="remove-hotel-booking text-red-600 hover:text-red-800">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                </svg>
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Room Type</label>
                <select name="hotel_bookings[{index}][room_type_id]" class="room-type-select w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    <option value="">Select room type...</option>
                    @foreach($hotels as $hotel)
                        @foreach($hotel->roomTypes as $roomType)
                        <option value="{{ $roomType->id }}" data-hotel-id="{{ $hotel->id }}">
                            {{ $hotel->name }} - {{ $roomType->name }} ({{ $roomType->capacity }} guests)
                        </option>
                        @endforeach
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Check-in Date</label>
                <input type="date" name="hotel_bookings[{index}][check_in]"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                       min="{{ session('booking.start_date') }}" max="{{ session('booking.end_date') }}" required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Check-out Date</label>
                <input type="date" name="hotel_bookings[{index}][check_out]"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                       min="{{ session('booking.start_date') }}" max="{{ session('booking.end_date') }}" required>
            </div>
        </div>
    </div>
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let hotelBookingIndex = 0;

    // Add hotel booking
    document.getElementById('add-hotel-booking').addEventListener('click', function() {
        const template = document.getElementById('hotel-booking-template').innerHTML;
        const html = template.replace(/{index}/g, hotelBookingIndex);

        const container = document.getElementById('hotel-bookings');
        const div = document.createElement('div');
        div.innerHTML = html;
        container.appendChild(div);

        hotelBookingIndex++;
    });

    // Remove hotel booking
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-hotel-booking') || e.target.closest('.remove-hotel-booking')) {
            e.target.closest('.hotel-booking-item').remove();
        }
    });
});
</script>
@endsection
