<?php

namespace Milan\KpIntershipTask\Database;

use Exception;
use mysqli;
use mysqli_sql_exception;

class MySqliConnectionFactory
{
    public function __construct(
        private readonly string $host,
        private readonly string $user,
        private readonly string $password,
        private readonly string $database
    ) {}

    public function createConnection(): mysqli
    {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

        try {
            return new mysqli($this->host,
                                $this->user,
                                $this->password,
                                $this->database);
        } catch (mysqli_sql_exception $e) {
            error_log("Database connection failed: " . $e->getMessage());
            throw new Exception("Database connection failed: " . $e->getMessage());
        }
    }
}