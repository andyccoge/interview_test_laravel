<?php
namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\Interfaces\ArticleRepositoryInterface;
use App\Repositories\Eloquent\EloquentArticleRepository;

class RepositoryServiceProvider extends ServiceProvider
{
  public function register()
  {
    // 綁定介面到具體實作
    $this->app->bind(ArticleRepositoryInterface::class, EloquentArticleRepository::class);
  }
}
