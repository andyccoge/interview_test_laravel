<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ArticleService;
use App\Http\Requests\Article\SearchArticleRequest;
use App\Http\Requests\Article\StoreArticleRequest;
use App\Http\Requests\Article\UpdateArticleRequest;

class ArticleController extends Controller
{
  private $articleService;
  public function __construct(ArticleService $articleService)
  {
    $this->articleService = $articleService;
  }

  public function getList(SearchArticleRequest $request)
  {
    $data = $request->validated();
    return response()->json($this->articleService->search($data));
  }

  public function index(SearchArticleRequest $request)
  {
    $data = $request->validated();
    return response()->json($this->articleService->search($data, false));
  }

  public function store(StoreArticleRequest $request)
  {
    $data = $request->validated();
    $post = $this->articleService->store($data, $request->file('img'));
    return response()->json($post);
  }

  public function show($id)
  {
    $item =  $this->articleService->find($id);
    if (!$item) {
      return response()->json(['errors' => ["id" => ["The title field is required."]]], 404);
    }
    return response()->json($item);
  }

  public function update(UpdateArticleRequest $request, $id)
  {
    $data = $request->validated();
    $result = $this->articleService->update($id, $data, $request->file('img'));
    return response()->json(['success' => $result]);
  }

  public function destroy($id)
  {
    $result = $this->articleService->delete($id);
    return response()->json(['success' => $result]);
  }
}
