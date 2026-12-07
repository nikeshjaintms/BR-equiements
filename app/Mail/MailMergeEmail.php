<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class MailMergeEmail extends Mailable
{
    use Queueable, SerializesModels;

    public string $emailSubject;
    public string $emailBody;
    public ?string $imagePath;
    public string $contentOrder;

    public function __construct(string $emailSubject, string $emailBody, ?string $imagePath = null, string $contentOrder = 'details_first')
    {
        $this->emailSubject = $emailSubject;
        $this->emailBody = $emailBody;
        $this->imagePath = $imagePath;
        $this->contentOrder = $contentOrder;
    }

    public function build()
    {
        return $this->subject($this->emailSubject)
            ->view('emails.mail_merge', [
                'body' => $this->emailBody,
                'imagePath' => $this->imagePath,
                'contentOrder' => $this->contentOrder,
            ]);
    }
}
