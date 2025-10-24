@extends('layouts.app')

@section('title', 'Booking Confirmation - PasangTrip')

@section('content')
<div class="min-h-screen bg-gray-50 py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Success Header -->
        <div class="text-center mb-8">
            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Booking Confirmed!</h1>
            <p class="text-lg text-gray-600">Your adventure booking has been successfully created.</p>
        </div>

        <!-- Booking Details -->
        <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
            <div class="flex justify-between items-start mb-6">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">Booking #{{ $reservation->booking_reference }}</h2>
                    <p class="text-gray-600">Created on {{ $reservation->created_at->format('M d, Y \a\t H:i') }}</p>
                </div>
                <div class="text-right">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                        @if($reservation->status === 'confirmed') bg-green-100 text-green-800
                        @elseif($reservation->status === 'pending_payment') bg-yellow-100 text-yellow-800
                        @else bg-gray-100 text-gray-800 @endif">
                        {{ ucfirst(str_replace('_', ' ', $reservation->status)) }}
                    </span>
                </div>
            </div>

            <!-- Trip Details -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                <div>
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Trip Information</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Location:</span>
                            <span class="font-medium">{{ $reservation->location->name }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Start Date:</span>
                            <span class="font-medium">{{ $reservation->start_date->format('M d, Y') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">End Date:</span>
                            <span class="font-medium">{{ $reservation->end_date->format('M d, Y') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Guests:</span>
                            <span class="font-medium">{{ $reservation->guest_count }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Total Amount:</span>
                            <span class="font-bold text-lg text-blue-600">Rp {{ number_format($reservation->total_amount, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Guest Information</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Name:</span>
                            <span class="font-medium">{{ $reservation->guest->name }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Email:</span>
                            <span class="font-medium">{{ $reservation->guest->email }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Phone:</span>
                            <span class="font-medium">{{ $reservation->guest->phone }}</span>
                        </div>
                        @if($reservation->emergency_contact_name)
                        <div class="flex justify-between">
                            <span class="text-gray-600">Emergency Contact:</span>
                            <span class="font-medium">{{ $reservation->emergency_contact_name }}</span>
                        </div>
                        @endif
                        @if($reservation->emergency_contact_phone)
                        <div class="flex justify-between">
                            <span class="text-gray-600">Emergency Phone:</span>
                            <span class="font-medium">{{ $reservation->emergency_contact_phone }}</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Services -->
            <div class="border-t pt-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Booked Services</h3>

                <div class="space-y-4">
                    <!-- Guide -->
                    @if($reservation->guide)
                    <div class="flex justify-between items-center p-4 bg-blue-50 rounded-lg">
                        <div>
                            <p class="font-medium text-gray-900">Guide: {{ $reservation->guide->name }}</p>
                            <p class="text-sm text-gray-600">License: {{ $reservation->guide->license_number }}</p>
                        </div>
                        <span class="text-sm text-gray-600">Included</span>
                    </div>
                    @endif

                    <!-- Hotel Bookings -->
                    @if($reservation->hotelBookings->count() > 0)
                        @foreach($reservation->hotelBookings as $hotelBooking)
                        <div class="flex justify-between items-center p-4 bg-green-50 rounded-lg">
                            <div>
                                <p class="font-medium text-gray-900">Hotel: {{ $hotelBooking->roomType->hotel->name }}</p>
                                <p class="text-sm text-gray-600">{{ $hotelBooking->roomType->name }}</p>
                                <p class="text-sm text-gray-600">
                                    {{ $hotelBooking->check_in->format('M d') }} - {{ $hotelBooking->check_out->format('M d, Y') }}
                                </p>
                            </div>
                            <span class="text-sm text-gray-600">Confirmed</span>
                        </div>
                        @endforeach
                    @endif

                    <!-- Boat -->
                    @if($reservation->boat)
                    <div class="flex justify-between items-center p-4 bg-purple-50 rounded-lg">
                        <div>
                            <p class="font-medium text-gray-900">Boat: {{ $reservation->boat->name }}</p>
                            <p class="text-sm text-gray-600">Capacity: {{ $reservation->boat->capacity }} guests</p>
                        </div>
                        <span class="text-sm text-gray-600">Included</span>
                    </div>
                    @endif

                    <!-- Porters -->
                    @if($reservation->porters->count() > 0)
                        @foreach($reservation->porters as $porter)
                        <div class="flex justify-between items-center p-4 bg-orange-50 rounded-lg">
                            <div>
                                <p class="font-medium text-gray-900">Porter: {{ $porter->name }}</p>
                            </div>
                            <span class="text-sm text-gray-600">Included</span>
                        </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="bg-white rounded-lg shadow-lg p-8">
            <h3 class="text-lg font-medium text-gray-900 mb-4">What's Next?</h3>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <div class="text-center p-4 border border-gray-200 rounded-lg">
                    <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                    </div>
                    <h4 class="font-medium text-gray-900 mb-2">Check Your Email</h4>
                    <p class="text-sm text-gray-600">Confirmation email sent to {{ $reservation->guest->email }}</p>
                </div>

                <div class="text-center p-4 border border-gray-200 rounded-lg">
                    <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                    <h4 class="font-medium text-gray-900 mb-2">Download PDF</h4>
                    <p class="text-sm text-gray-600">Get your booking details as PDF</p>
                </div>

                <div class="text-center p-4 border border-gray-200 rounded-lg">
                    <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                        </svg>
                    </div>
                    <h4 class="font-medium text-gray-900 mb-2">Contact Support</h4>
                    <p class="text-sm text-gray-600">Need help? Contact our team</p>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('reservation.pdf', $reservation->id) }}"
                   target="_blank"
                   class="inline-flex items-center px-6 py-3 bg-blue-600 border border-transparent rounded-md text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    Download PDF
                </a>

                <a href="{{ route('home') }}"
                   class="inline-flex items-center px-6 py-3 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Back to Home
                </a>

                <a href="mailto:support@pasangtrip.com"
                   class="inline-flex items-center px-6 py-3 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                    Contact Support
                </a>
            </div>
        </div>

        <!-- Important Notes -->
        <div class="bg-yellow-50 border border-yellow-200 rounded-md p-6 mt-8">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-yellow-800">Important Notes</h3>
                    <div class="mt-2 text-sm text-yellow-700">
                        <ul class="list-disc list-inside space-y-1">
                            <li>Please arrive at the meeting point 30 minutes before your scheduled time</li>
                            <li>Bring your booking confirmation and valid ID</li>
                            <li>Weather conditions may affect your trip - check with your guide</li>
                            <li>Cancellation policy: Free cancellation up to 48 hours before departure</li>
                            <li>For any changes, contact us at least 24 hours in advance</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
