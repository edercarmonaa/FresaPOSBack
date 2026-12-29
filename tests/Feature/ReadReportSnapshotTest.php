<?php

namespace Tests\Feature;

use Closure;
use Illuminate\Database\Connection;
use Illuminate\Database\DatabaseManager;
use Illuminate\Support\Facades\DB;
use Modules\Core\Contracts\TransactionManager;
use Modules\Reports\Infrastructure\ReadReportSnapshot;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

final class ReadReportSnapshotTest extends TestCase
{
    public static function isolationLevels(): array
    {
        return [
            'Azure con SNAPSHOT' => [1, 'SNAPSHOT'],
            'sin SNAPSHOT' => [0, 'SERIALIZABLE'],
        ];
    }

    #[DataProvider('isolationLevels')]
    public function test_isolation_is_set_before_begin_and_restored_after_read(int $state, string $expected): void
    {
        $connection = $this->createStub(Connection::class);
        $connection->method('transactionLevel')->willReturn(0);
        $connection->method('select')->willReturn([(object) ['Set Option' => 'isolation level', 'Value' => 'read committed snapshot']]);
        $connection->method('selectOne')->willReturn((object) [
            'value' => -1, 'deadlock_priority' => 0, 'snapshot_isolation_state' => $state,
        ]);
        $level = 'READ COMMITTED';
        $connection->method('unprepared')->willReturnCallback(function (string $sql) use (&$level): bool {
            $prefix = 'SET TRANSACTION ISOLATION LEVEL ';
            if (str_starts_with($sql, $prefix)) {
                $level = substr($sql, strlen($prefix));
            }

            return true;
        });
        $manager = $this->createStub(DatabaseManager::class);
        $manager->method('connection')->willReturn($connection);
        DB::swap($manager);

        $transactions = $this->createMock(TransactionManager::class);
        $transactions->expects($this->once())->method('run')->willReturnCallback(function (Closure $operation) use (&$level, $expected) {
            $this->assertSame($expected, $level, 'Aislamiento al iniciar la transacción');

            return $operation();
        });

        $snapshot = new ReadReportSnapshot($transactions);
        $this->assertSame($expected, $snapshot->run(fn (string $isolation) => $isolation));
        $this->assertSame('READ COMMITTED', $level);
    }
}
