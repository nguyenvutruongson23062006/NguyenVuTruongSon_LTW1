<?php
declare(strict_types=1);

class Database
{
    private string $host = 'localhost';
    private int $port = 3306;
    private string $username = 'root';
    private string $password = '';
    private string $databaseName = 'nguyenvutruongson_mydb1';

    public function getConnection(): mysqli
    {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $connection = new mysqli(
            $this->host,
            $this->username,
            $this->password,
            $this->databaseName,
            $this->port
        );
        $connection->set_charset('utf8mb4');

        return $connection;
    }
}
