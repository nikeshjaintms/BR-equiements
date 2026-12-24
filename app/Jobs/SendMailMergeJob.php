<?php

namespace App\Jobs;

use App\Mail\MailMergeEmail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendMailMergeJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $backoff = 180;

    public array $batch;
    public ?string $imagePath;

    public function __construct(array $batch, ?string $imagePath = null)
    {
        $this->batch = $batch;
        $this->imagePath = $imagePath;
    }

    public function handle(): void
    {
        foreach ($this->batch as $item) {
            try {
                Mail::to($item['to'])->send(new MailMergeEmail($item['subject'], $item['body'], $this->imagePath));
                usleep(300000);
            } catch (\Throwable $e) {
                Log::error('MailMerge queued send failed for ' . $item['to'] . ': ' . $e->getMessage());
                Mail::purge('smtp');
            }
        }
    }
}
