<?php

namespace App\Services;

use App\Models\Reservation;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class PdfService
{
    /**
     * Generate booking confirmation PDF
     */
    public function generateBookingPdf(Reservation $reservation): string
    {
        $data = [
            'reservation' => $reservation->load([
                'guest',
                'location',
                'reservationGuides.guide.user',
                'hotelBookings.hotel',
                'reservationPorters.porter',
                'reservationBoats.boat',
                'payments'
            ]),
        ];

        $pdf = Pdf::loadView('pdf.booking-confirmation', $data);
        
        $filename = 'booking-' . $reservation->booking_reference . '.pdf';
        $path = 'bookings/' . $filename;
        
        Storage::put($path, $pdf->output());
        
        return $path;
    }

    /**
     * Generate invoice PDF
     */
    public function generateInvoicePdf(Reservation $reservation): string
    {
        $data = [
            'reservation' => $reservation->load([
                'guest',
                'location',
                'reservationGuides.guide.user',
                'hotelBookings.hotel',
                'reservationPorters.porter',
                'reservationBoats.boat',
                'payments'
            ]),
        ];

        $pdf = Pdf::loadView('pdf.invoice', $data);
        
        $filename = 'invoice-' . $reservation->booking_reference . '.pdf';
        $path = 'invoices/' . $filename;
        
        Storage::put($path, $pdf->output());
        
        return $path;
    }

    /**
     * Generate guest details PDF for institutions
     */
    public function generateGuestDetailsPdf(Reservation $reservation): string
    {
        $data = [
            'reservation' => $reservation->load([
                'guest',
                'location',
                'reservationGuides.guide.user',
            ]),
        ];

        $pdf = Pdf::loadView('pdf.guest-details', $data);
        
        $filename = 'guest-details-' . $reservation->booking_reference . '.pdf';
        $path = 'guest-details/' . $filename;
        
        Storage::put($path, $pdf->output());
        
        return $path;
    }

    /**
     * Generate assignment details PDF
     */
    public function generateAssignmentPdf(Reservation $reservation): string
    {
        $data = [
            'reservation' => $reservation->load([
                'guest',
                'location',
                'reservationGuides.guide.user',
                'hotelBookings.hotel.roomTypes',
                'reservationPorters.porter',
                'reservationBoats.boat',
            ]),
        ];

        $pdf = Pdf::loadView('pdf.assignment-details', $data);
        
        $filename = 'assignment-' . $reservation->booking_reference . '.pdf';
        $path = 'assignments/' . $filename;
        
        Storage::put($path, $pdf->output());
        
        return $path;
    }

    /**
     * Get PDF download URL
     */
    public function getPdfUrl(string $path): string
    {
        return Storage::url($path);
    }
}