<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
// use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
// use Illuminate\Mail\Mailables\Content;
// use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class WelcomeEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $emailData;

    /**
     * Create a new message instance.
     */
    public function __construct($emailData)
    {
        $this->emailData = $emailData;
    }

    /**
     * Get the message envelope.
     */
    public function build()
    {
        return $this->view('sendmail')->with([
            'name' => $this->emailData['name'],
            'email' => $this->emailData['email'],
            'phone' => $this->emailData['phone'],
            'subject' => $this->emailData['subject'],
            'msg' => $this->emailData['msg'],
        ]);
    }
}
