<?php

namespace App\Mail;

use App\Models\Reservation;
use App\Models\Institution;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class InstitutionNotification extends Mailable
{
    use Queueable, SerializesModels;

    public Reservation $reservation;
    public Institution $institution;
    public ?string $guestDetailsPdfPath;

    /**
     * Create a new message instance.
     */
    public function __construct(Reservation $reservation, Institution $institution, ?string $guestDetailsPdfPath = null)
    {
        $this->reservation = $reservation;
        $this->institution = $institution;
        $this->guestDetailsPdfPath = $guestDetailsPdfPath;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Guest Notification - ' . $this->reservation->booking_reference,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.institution-notification',
            with: [
                'reservation' => $this->reservation,
                'institution' => $this->institution,
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        $attachments = [];

        if ($this->guestDetailsPdfPath && Storage::exists($this->guestDetailsPdfPath)) {
            $attachments[] = Attachment::fromStorage($this->guestDetailsPdfPath)
                ->as('guest-details.pdf')
                ->withMime('application/pdf');
        }

        return $attachments;
    }
}