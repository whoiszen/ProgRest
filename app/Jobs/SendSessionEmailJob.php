<?php

namespace App\Jobs;

use App\Mail\SessionCompleteMail;
use App\Models\WorkoutSession;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendSessionEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $backoff = 30;

    public function __construct(public WorkoutSession $session) {}

    public function handle(): void
    {
        $session = $this->session->load(['user', 'routine']);
        Mail::to($session->user->email)
            ->send(new SessionCompleteMail($session));
    }
}
