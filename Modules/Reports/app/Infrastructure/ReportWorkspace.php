<?php

namespace Modules\Reports\Infrastructure;

use Closure;
use Illuminate\Support\Facades\Log;
use Modules\Core\Contracts\ExceptionDiagnostic;
use Modules\Reports\Contracts\GeneratedReport;
use Throwable;

final class ReportWorkspace
{
    /** @param Closure(string): GeneratedReport $generate */
    public function run(Closure $generate): GeneratedReport
    {
        $root = storage_path('framework/report-exports');
        $path = $root.DIRECTORY_SEPARATOR.bin2hex(random_bytes(16));
        if (is_link($root) || (! is_dir($root) && ! @mkdir($root, 0700, true) && ! is_dir($root))
            || ! @mkdir($path, 0700)) {
            throw new ReportStorageException;
        }

        try {
            return $generate($path);
        } finally {
            // Sólo archivos de esta generación. Nunca recorrer otros trabajos.
            try {
                foreach (new \FilesystemIterator($path) as $file) {
                    if (! @unlink($file->getPathname())) {
                        throw new ReportStorageException;
                    }
                }
                if (! @rmdir($path)) {
                    throw new ReportStorageException;
                }
            } catch (Throwable $e) {
                Log::warning('Report workspace cleanup failed.', ExceptionDiagnostic::context($e));
            }
        }
    }
}
