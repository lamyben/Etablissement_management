<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class updateEmail extends Mailable
{
    use Queueable, SerializesModels;
    public $update;

    /**
     * Create a new message instance.
     */
    public function __construct($update)
    {
       $this->update=$update;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'mise a jour effectuee',
        );
    }

    /**
     * Get the message content definition.
     */

     public function build()
    {
        return $this->from('your_email@example.com')
                    ->subject('Alert de modification')
                    ->view('emails.updateProfile')
                    ->with('details', $this->update);
    }
    // public function content(): Content
    // {
    //     return new Content(
    //         view: 'view.name',
    //     );
    // }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
