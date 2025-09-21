<?php
namespace App\Repositories\Eloquent;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use App\Models\Article;
use App\Repositories\BaseRepository;
use App\Repositories\Interfaces\ArticleRepositoryInterface;

class EloquentArticleRepository extends BaseRepository implements ArticleRepositoryInterface
{
  protected $model;

  public function __construct(Article $model){ parent::__construct($model); }

  public function activePaginated(array $data): LengthAwarePaginator
  {
    $query = $this->model->newQuery();
    $query->active();
    $query->order();
    $query = $this->buildSearchQuery($query, $data);
    $perPage = $data['per_page'] ?? 10;
    return $query->paginate($perPage);
  }

  public function allPaginated(array $data): LengthAwarePaginator
  {
    $query = $this->model->newQuery();
    $query->order();
    $query = $this->buildSearchQuery($query, $data);
    $perPage = $data['per_page'] ?? 10;
    return $query->paginate($perPage);
  }

  public function buildSearchQuery(Builder $query, array $data): Builder
  {
    if(array_key_exists('keyword', $data)){
      $keyword = $data['keyword'];
      $query = $query->where(function($query) use ($keyword) {
        $query->where('title', 'LIKE', "%{$keyword}%")
              ->orWhere('content', 'LIKE', "%{$keyword}%");
      });
    }
    if(array_key_exists('active', $data)){
      $query = $query->where('active', $data['active']);
    }
    return $query;
  }
}
