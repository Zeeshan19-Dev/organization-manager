<?php

namespace Tests\Feature;

use App\Jobs\ProcessContact;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class ProcessContactJobTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_dispatch_process_contact_job(): void
    {
        Queue::fake();

        ProcessContact::dispatch('John Doe', 'process');

        Queue::assertPushed(ProcessContact::class, function ($job) {
            return $job->contactName === 'John Doe' && $job->action === 'process';
        });
    }

    public function test_job_route_returns_success(): void
    {
        $user = \App\Models\User::factory()->create();

        $response = $this->actingAs($user)->get('/test-job');

        $response->assertStatus(200);
        $response->assertJson(['message' => 'Job dispatched successfully']);
    }
}
