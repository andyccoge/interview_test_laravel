<?php
namespace App\Repositories;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use App\Repositories\Interfaces\RepositoryInterface;

abstract class BaseRepository implements RepositoryInterface
{
  protected $model;

  public function __construct(Model $model)
  {
    $this->model = $model;
  }

  public function create(array $data): Model
  {
    return $this->model->create($data);
  }

  public function update(int $id, array $data): bool
  {
    $record = $this->find($id);
    if ($record) {
      return $record->update($data);
    }
    return false;
  }

  public function delete(int $id): bool
  {
    $record = $this->find($id);
    if ($record) {
      return $record->delete();
    }
    return false;
  }

  public function find(int $id): ?Model
  {
    return $this->model->find($id);
  }

  abstract public function allPaginated(array $data): LengthAwarePaginator;
  abstract public function buildSearchQuery(Builder $query, array $data): Builder;
}