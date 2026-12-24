<?php

namespace App\Database;

use Illuminate\Database\Connectors\SqlServerConnector as LaravelSqlServerConnector;
use PDO;

final class SqlServerConnector extends LaravelSqlServerConnector
{
    public function connect(array $config): PDO
    {
        $pdo = parent::connect($config);
        // Laravel envía año-mes-día. Con SQLSRV, el SET preparado no persiste en la sesión.
        $pdo->exec('SET DATEFORMAT ymd');

        return $pdo;
    }
}
