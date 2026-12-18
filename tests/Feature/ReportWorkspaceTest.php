<?php

namespace Tests\Feature;

use Illuminate\Foundation\Console\ServeCommand;
use Modules\Reports\Contracts\GeneratedReport;
use Modules\Reports\Infrastructure\ReportRenderer;
use Modules\Reports\Infrastructure\ReportStorageException;
use Modules\Reports\Infrastructure\ReportWorkspace;
use RuntimeException;
use Tests\Fixtures\UI05\ReportFixture;
use Tests\TestCase;

class ReportWorkspaceTest extends TestCase
{
    public function test_overlapping_exports_have_private_directories_and_clean_up_after_failure(): void
    {
        $workspace = new ReportWorkspace;
        $outer = $inner = null;
        try {
            $workspace->run(function (string $path) use ($workspace, &$outer, &$inner): never {
                $outer = $path;
                $this->assertStringStartsWith(storage_path('framework/report-exports'), $path);
                file_put_contents($path.'/document', 'outer');
                $workspace->run(function (string $second) use ($path, &$inner): GeneratedReport {
                    $inner = $second;
                    $this->assertNotSame($second, $path);
                    file_put_contents($second.'/document', 'inner');

                    return new GeneratedReport('test', 'text/plain', 'test.txt');
                });
                $this->assertDirectoryDoesNotExist($inner);
                $this->assertSame('outer', file_get_contents($path.'/document'));
                throw new RuntimeException('interrupted');
            });
            $this->fail('Se esperaba la interrupción del trabajo.');
        } catch (RuntimeException $e) {
            $this->assertSame('interrupted', $e->getMessage());
        }
        $this->assertDirectoryDoesNotExist($outer);
    }

    public function test_storage_failure_does_not_fall_back_to_public_or_shared_temp(): void
    {
        $original = storage_path();
        $this->app->useStoragePath(__FILE__);
        try {
            foreach (['pdf', 'xlsx'] as $format) {
                try {
                    app(ReportRenderer::class)->render(ReportFixture::make('products'), $format);
                    $this->fail('No se debe entregar el documento.');
                } catch (ReportStorageException $e) {
                    $this->assertSame('', $e->getMessage());
                }
            }
        } finally {
            $this->app->useStoragePath($original);
        }
    }

    public function test_windows_serve_preserves_temporary_directory_variables(): void
    {
        if (PHP_OS_FAMILY === 'Windows') {
            $this->assertContains('TEMP', ServeCommand::$passthroughVariables);
            $this->assertContains('TMP', ServeCommand::$passthroughVariables);
        }
        $this->assertNotContains('DB_PASSWORD', ServeCommand::$passthroughVariables);
    }
}
