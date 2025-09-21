<?php
namespace App\Services;

use Illuminate\Http\UploadedFile;
use App\Repositories\Interfaces\ArticleRepositoryInterface;

class ArticleService
{
  private $articleRepository;

  public function __construct(ArticleRepositoryInterface $articleRepository)
  {
    $this->articleRepository = $articleRepository;
  }

  public function search(array $data, $onlyActive = true){
    if($onlyActive){
      $result = $this->articleRepository->activePaginated($data);
    }else{
      $result = $this->articleRepository->allPaginated($data);
    }
    return $result;
  }

  public function find(int $id){
    return $this->articleRepository->find($id);
  }

  public function store(array $data, ?UploadedFile $image = null)
  {
    if ($image) {
      $data['img'] = $image->store('upload', 'public');
    }
    return $this->articleRepository->create($data);
  }

  public function update(int $id, array $data, ?UploadedFile $image = null)
  {
    if ($image) {
      $data['img'] = $image->store('upload', 'public');
    }
    return $this->articleRepository->update($id, $data);
  }

  public function delete(int $id){
    return $this->articleRepository->delete($id);
  }
}
