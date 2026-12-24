<?php

namespace Tests\Feature;

use Illuminate\Contracts\Foundation\MaintenanceMode;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Process;
use Tests\TestCase;

final class AzureSchedulerTest extends TestCase
{
    /** @return array<string,string> */
    private function signed(int $offset = 0): array
    {
        $stamp = (string) (intdiv(time(), 60) * 60 + $offset);
        $key = str_repeat('a', 64);
        config(['azure.scheduler_secret' => $key]);

        return ['X-Tick' => $stamp, 'X-Signature' => hash_hmac('sha256', "POST\n/internal/scheduler\n".$stamp, $key)];
    }

    public function test_invalid_requests_never_launch_artisan(): void
    {
        Process::fake();
        $this->post('/internal/scheduler')->assertForbidden();
        foreach ([-60, 60] as $offset) {
            $this->post('/internal/scheduler', [], $this->signed($offset))->assertForbidden();
        }
        $this->post('/internal/scheduler?cmd=list', [], $this->signed())->assertForbidden();
        $this->postJson('/internal/scheduler', ['cmd' => 'list'], $this->signed())->assertForbidden();
        $this->post('/internal/scheduler', [], ['X-Signature' => 'bad'] + $this->signed())->assertForbidden();
        Process::assertNothingRan();
    }

    public function test_lock_and_replay_prevent_duplicate_execution(): void
    {
        Process::fake();
        $lock = Cache::lock('scheduler:running', 120);
        $this->assertTrue($lock->get());
        $this->post('/internal/scheduler', [], $this->signed())->assertStatus(409);
        $lock->release();
        $headers = $this->signed();
        $this->post('/internal/scheduler', [], $headers)->assertNoContent();
        $this->post('/internal/scheduler', [], $headers)->assertStatus(409);
        Process::assertRanTimes(fn ($process) => in_array('schedule:run', $process->command, true), 1);
    }

    public function test_maintenance_blocks_even_a_signed_request(): void
    {
        Process::fake();
        $mode = $this->createStub(MaintenanceMode::class);
        $mode->method('active')->willReturn(true);
        $mode->method('data')->willReturn(['status' => 503]);
        $this->app->instance(MaintenanceMode::class, $mode);
        $this->post('/internal/scheduler', [], $this->signed())->assertStatus(503);
        Process::assertNothingRan();
    }

    public function test_failure_is_private_and_consumes_the_minute(): void
    {
        Process::fake(['*' => Process::result(errorOutput: 'private', exitCode: 1)]);
        $headers = $this->signed();
        $this->post('/internal/scheduler', [], $headers)->assertStatus(503)->assertContent('');
        $this->post('/internal/scheduler', [], $headers)->assertStatus(409);
    }
}
