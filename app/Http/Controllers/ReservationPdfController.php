<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReservationPdfController extends Controller
{
    public function generate(Reservation $reservation)
    {
        // For now, allow all authenticated users to download PDFs
        // TODO: Implement proper role-based access control

        // Load all necessary relationships
        $reservation->load([
            'user',
            'location',
            'reservationGuides.guide',
            'reservationBoats.boat',
            'hotelBookings.hotel',
            'reservationPorters.porter',
            'payments'
        ]);

        $pdf = Pdf::loadView('pdf.reservation-details', compact('reservation'));

        return $pdf->download('reservation-' . $reservation->booking_reference . '.pdf');
    }
}
