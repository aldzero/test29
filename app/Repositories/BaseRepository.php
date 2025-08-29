<?php

namespace App\Repositories;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

abstract class BaseRepository
{
    protected Builder $queryBuilder;

    public function getAll(): array
    {
        return $this->queryBuilder->get()->all();
    }

    public function create(array $attributes): void
    {
        $this->queryBuilder->create($attributes);
    }

    public function update(int $id, array $attributes): void
    {
        $this->queryBuilder->where('id', $id)->update($attributes);
    }

    public function delete(int $id): void
    {
        $this->queryBuilder->where('id', $id)->delete();
    }
}
