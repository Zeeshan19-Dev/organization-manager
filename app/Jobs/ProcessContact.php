<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ProcessContact implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 120;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public string $contactName,
        public string $action = 'process'
    ) {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Log::info('Processing contact job', [
            'contact_name' => $this->contactName,
            'action' => $this->action,
            'timestamp' => now(),
        ]);

        // Simulate some processing time
        sleep(2);

        Log::info('Contact processing completed', [
            'contact_name' => $this->contactName,
            'action' => $this->action,
            'completed_at' => now(),
        ]);
    }
}
