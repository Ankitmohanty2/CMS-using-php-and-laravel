<?php

namespace App\Repositories\Contracts;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

interface BaseRepositoryInterface
{
    /**
     * @param  array<int, string>  $columns
     */
    public function all(array $columns = ['*']): Collection;

    /**
     * @param  array<int, string>  $columns
     */
    public function paginate(int $perPage = 15, array $columns = ['*']): LengthAwarePaginator;

    /**
     * @param  array<int, string>  $columns
     */
    public function find(int $id, array $columns = ['*']): ?Model;

    /**
     * @param  array<int, string>  $columns
     */
    public function findOrFail(int $id, array $columns = ['*']): Model;

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): Model;

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(Model|int $model, array $data): Model;

    public function delete(Model|int $model): bool;

    public function withTrashed(): self;

    public function restore(Model|int $model): bool;

    public function query(): Builder;
}
