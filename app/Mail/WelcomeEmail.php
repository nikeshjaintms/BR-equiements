<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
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
     * Build the message envelope and view.
     */
    public function build()
    {
        $subject = !empty($this->emailData['subject']) && $this->emailData['subject'] !== 'Website Inquiry'
            ? 'Inquiry: ' . $this->emailData['subject'] . ' - ' . $this->emailData['name']
            : 'New Website Inquiry from ' . $this->emailData['name'];

        $mail = $this->subject($subject)
                    ->view('sendmail')
                    ->with([
                        'name' => $this->emailData['name'],
                        'email' => $this->emailData['email'],
                        'phone' => $this->emailData['phone'],
                        'subject' => $this->emailData['subject'],
                        'msg' => $this->emailData['msg'],
                    ]);

        if (!empty($this->emailData['email'])) {
            $mail->replyTo($this->emailData['email'], $this->emailData['name'] ?? null);
        }

        return $mail;
    }
}

