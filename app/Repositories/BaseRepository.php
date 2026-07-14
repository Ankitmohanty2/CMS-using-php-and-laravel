<?php

namespace App\Repositories;

use App\Repositories\Contracts\BaseRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

abstract class BaseRepository implements BaseRepositoryInterface
{
    protected bool $includeTrashed = false;

    public function __construct(protected Model $model)
    {
    }

    /**
     * @param  array<int, string>  $columns
     */
    public function all(array $columns = ['*']): Collection
    {
        return $this->newQuery()->get($columns);
    }

    /**
     * @param  array<int, string>  $columns
     */
    public function paginate(int $perPage = 15, array $columns = ['*']): LengthAwarePaginator
    {
        return $this->newQuery()->paginate($perPage, $columns);
    }

    /**
     * @param  array<int, string>  $columns
     */
    public function find(int $id, array $columns = ['*']): ?Model
    {
        return $this->newQuery()->find($id, $columns);
    }

    /**
     * @param  array<int, string>  $columns
     */
    public function findOrFail(int $id, array $columns = ['*']): Model
    {
        return $this->newQuery()->findOrFail($id, $columns);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): Model
    {
        return $this->model->newQuery()->create($data);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(Model|int $model, array $data): Model
    {
        $record = $this->resolveModel($model);

        $record->update($data);

        return $record->fresh();
    }

    public function delete(Model|int $model): bool
    {
        $record = $this->resolveModel($model);

        return (bool) $record->delete();
    }

    public function withTrashed(): self
    {
        $clone = clone $this;
        $clone->includeTrashed = true;

        return $clone;
    }

    public function restore(Model|int $model): bool
    {
        $record = is_int($model)
            ? $this->model->newQuery()->withTrashed()->findOrFail($model)
            : $model;

        return (bool) $record->restore();
    }

    public function query(): Builder
    {
        return $this->newQuery();
    }

    protected function newQuery(): Builder
    {
        $query = $this->model->newQuery();

        if ($this->includeTrashed && $this->usesSoftDeletes()) {
            $query->withTrashed();
        }

        return $query;
    }

    protected function resolveModel(Model|int $model): Model
    {
        if ($model instanceof Model) {
            return $model;
        }

        return $this->findOrFail($model);
    }

    protected function usesSoftDeletes(): bool
    {
        return method_exists($this->model, 'trashed');
    }
}
