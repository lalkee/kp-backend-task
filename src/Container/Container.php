<?php

namespace Milan\KpIntershipTask\Container;

use Psr\Container\ContainerInterface;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;
use Throwable;

class Container implements ContainerInterface
{
    private array $bindings = [];
    private array $instances = [];

    public function __construct(array $bindings)
    {
        $this->bindings = $bindings;
    }

    public function get(string $id)
    {
        if (!$this->has($id)) {
            throw new NotFoundException("Entry not found: $id");
        }

        if (isset($this->instances[$id])) {
            return $this->instances[$id];
        }

        $entry = $this->bindings[$id];

        if ($entry instanceof \Closure) {
            try {
                $this->instances[$id] = $entry($this);
                return $this->instances[$id];
            } catch (Throwable $e) {
                throw new ContainerException("Error while retrieving entry: $id", 0, $e);
            }
        }

        return $entry;
    }

    public function has(string $id): bool
    {
        return isset($this->bindings[$id]);
    }
}
