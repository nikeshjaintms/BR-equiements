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
        $mail = $this->subject($this->emailSubject);
        $imageSrc = null;

        if ($this->imagePath && file_exists($this->imagePath)) {
            $imageSrc = $mail->embed($this->imagePath);
        }

        return $mail->view('emails.mail_merge', [
            'body' => $this->emailBody,
            'imageSrc' => $imageSrc,
            'contentOrder' => $this->contentOrder,
        ]);
    }
}
