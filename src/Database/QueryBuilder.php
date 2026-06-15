<?php

namespace Milan\KpIntershipTask\Database;

class QueryBuilder
{
    private string $type = 'SELECT';
    private string $table = '';
    private array $columns = ['*'];
    private array $where = [];
    private array $bindValues = [];
    private array $insertData = [];

    public function __construct()
    {
    }

    public function select(string $table, array $columns =['*']) : self
    {
        $this->type = 'SELECT';
        $this->table = $table;
        $this->columns = $columns;
        return $this;
    }

    public function insert(string $table, array $data) : self
    {
        $this->type = 'INSERT';
        $this->table = $table;
        $this->insertData = $data;
        return $this;
    }

    public function where(string $column, string $value) : self
    {
        $this->where[] = "$column = ?";
        $this->bindValues[] = $value;
        return $this;
    }

    public function compile() : array
    {
        if($this->type === 'INSERT') {
            $columns = implode(', ', array_keys($this->insertData));
            $placeholders = $this->insertData
                    |> count(...)
                    |> (fn($x) => array_fill(0, $x, '?'))
                    |> (fn($x) => implode(', ', $x));
            $sql = "INSERT INTO {$this->table} ($columns) VALUES ($placeholders)";
            return [$sql, array_values($this->insertData)];
        }

        $columnsStr = implode(', ', $this->columns);
        $sql = "SELECT $columnsStr FROM {$this->table}";

        if(!empty($this->where)) {
            $sql .= " WHERE " . implode(' AND ', $this->where);
        }

        return [$sql, $this->bindValues];
    }

}