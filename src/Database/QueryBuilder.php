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

    public function where(string $column, string $operator, mixed $value = null) : self
    {
        if ($value instanceof SqlExpression) {
            $this->where[] = "$column $operator $value";
        } elseif ($value !== null) {
            $this->where[] = "$column $operator ?";
            $this->bindValues[] = $value;
        } else {
            // Treat $operator as the value, and set default operator to '='
            $this->where[] = "$column = ?";
            $this->bindValues[] = $operator;
        }
        return $this;
    }

    public function compile() : array
    {
        if($this->type === 'INSERT') {
            $columns = implode(', ', array_keys($this->insertData));
            $values = [];
            $bindValues = [];

            foreach ($this->insertData as $value) {
                if ($value instanceof SqlExpression) {
                    $values[] = (string)$value;
                } else {
                    $values[] = '?';
                    $bindValues[] = $value;
                }
            }
            $placeholders = implode(', ', $values);
            $sql = "INSERT INTO {$this->table} ($columns) VALUES ($placeholders)";
            return [$sql, $bindValues];
        }

        $columnsStr = implode(', ', $this->columns);
        $sql = "SELECT $columnsStr FROM {$this->table}";

        if(!empty($this->where)) {
            $sql .= " WHERE " . implode(' AND ', $this->where);
        }

        return [$sql, $this->bindValues];
    }

}