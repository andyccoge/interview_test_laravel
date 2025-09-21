<?php
namespace App\Repositories\Interfaces;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use App\Repositories\Interfaces\RepositoryInterface;

interface ArticleRepositoryInterface extends RepositoryInterface
{
  public function activePaginated(array $data): LengthAwarePaginator;
}
