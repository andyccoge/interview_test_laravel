<?php
namespace App\Repositories\Interfaces;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface RepositoryInterface
{
  public function create(array $data): Model;
  public function update(int $id, array $data): bool;
  public function delete(int $id): bool;
  public function find(int $id): ?Model;
  public function allPaginated(array $data): LengthAwarePaginator;
  public function buildSearchQuery(Builder $query, array $data): Builder;
}
