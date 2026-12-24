<?php

namespace App\Http;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Process;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

final class SchedulerTick
{
    public function __invoke(Request $request): Response
    {
        $key = (string) config('azure.scheduler_secret');
        $stamp = (string) $request->header('X-Tick');
        $minute = intdiv(time(), 60);
        if (! preg_match('/^[a-f0-9]{64}$/D', $key)
            || $request->getContent() !== '' || $request->getQueryString() !== null
            || $stamp !== (string) ($minute * 60)
            || ! hash_equals(hash_hmac('sha256', "POST\n/internal/scheduler\n".$stamp, $key), (string) $request->header('X-Signature'))) {
            return response('', 403);
        }

        try {
            $lock = Cache::lock('scheduler:running', 120);
            if (! $lock->get()) {
                return response('', 409);
            }
            try {
                if (app()->isDownForMaintenance()) {
                    return response('', 503);
                }
                if (! Cache::add('scheduler:'.$stamp, true, 180)) {
                    return response('', 409);
                }
                $result = Process::path(base_path())->timeout(48)->quietly()->run(['timeout', '--kill-after=3s', '40s', 'php', 'artisan', 'schedule:run', '--no-interaction']);
                $code = $result->exitCode();
                Log::info('Scheduler tick', ['minute' => $minute, 'exit' => $code]);

                return response('', $code === 0 ? 204 : 503);
            } finally {
                $lock->release();
            }
        } catch (Throwable) {
            Log::error('Scheduler unavailable', ['minute' => $minute]);

            return response('', 503);
        }
    }
}
