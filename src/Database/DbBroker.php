<?php

namespace Milan\KpIntershipTask\Database;

use mysqli;
use mysqli_stmt;

class DbBroker implements DatabaseInterface
{
    private ?mysqli $connection = null;

    public function __construct(private MySqliConnectionFactory $connectionFactory)
    {
    }

    private function getConnection() : mysqli
    {
        if ($this->connection === null) {
            $this->connection = $this->connectionFactory->createConnection();
        }
        return $this->connection;
    }

    private function executeStatement(string $sql, array $params) : mysqli_stmt
    {
        $db = $this->getConnection();
        $stmt = $db->prepare($sql);

        if (!empty($params)) {
            $types = str_repeat('s', count($params));
            $stmt->bind_param($types, ...$params);
        }

        $stmt->execute();
        return $stmt;
    }

    public function select(string $sql, array $params = []) : array
    {
        $stmt = $this->executeStatement($sql, params: $params);
        $result = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        return $result;
    }

    public function insert(string $sql, array $params = []) : int
    {
        $stmt = $this->executeStatement($sql, $params);
        $insertId = $this->getConnection()->insert_id;
        $affectedRows = $stmt->affected_rows;
        $stmt->close();

        return $insertId ?: $affectedRows;
    }
}