<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class UpcomingEventsEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $alumni;
    public $event;

    public function __construct($alumni, $event)
    {
        $this->alumni = $alumni;
        $this->event = $event;
    }

    public function build()
    {
        return $this->subject('Upcoming Event: ' . $this->event->title)
            ->markdown('emails.upcoming-events');
    }
}
