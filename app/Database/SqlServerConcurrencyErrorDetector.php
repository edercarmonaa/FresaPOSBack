<?php

namespace App\Database;

use Illuminate\Database\ConcurrencyErrorDetector;
use Illuminate\Database\DeadlockException;
use PDOException;
use Throwable;

final class SqlServerConcurrencyErrorDetector extends ConcurrencyErrorDetector
{
    public function causedByConcurrencyError(Throwable $e): bool
    {
        // En transacciones anidadas Laravel puede envolver SQLSTATE 40001 con código 0.
        // SQL Server ya revirtió la transacción completa, incluidos sus savepoints.
        $source = $e;
        while ($source instanceof DeadlockException && $source->getPrevious() !== null) {
            $source = $source->getPrevious();
        }

        if ($source !== $e && $source instanceof PDOException
            && ($source->errorInfo[0] ?? null) === '40001'
            && (int) ($source->errorInfo[1] ?? 0) === 1205) {
            return true;
        }

        return parent::causedByConcurrencyError($e);
    }
}
