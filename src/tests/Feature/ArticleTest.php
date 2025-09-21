<?php
namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Testing\DatabaseTransactions;

class ArticleTest extends TestCase
{
  use DatabaseTransactions;

  public function test_add_article()
  {
    // 模擬 Storage
    Storage::fake('public');

    // 模擬一個圖片檔案
    $file = UploadedFile::fake()->image('test_image.jpg');

    // 模擬呼叫 API，注意路由和中介層授權
    $response = $this->withHeaders([
      'Authorization' => 'Basic ' . base64_encode('admin@example.com:admin'),
    ])->post('/api/articles', [
        'title' => '測試文章',
        'content' => '測試文章內容容容容',
        'img' => $file,
    ], ['CONTENT_TYPE' => 'multipart/form-data',]);

    // 驗證回傳狀態
    $response->assertStatus(200);

    // 驗證該檔案是否存到測試用 Storage
    Storage::disk('public')->assertExists('upload/' . $file->hashName());
  }

  public function test_update_article()
  {
    // 模擬 Storage
    Storage::fake('public');

    // 模擬一個圖片檔案
    $file = UploadedFile::fake()->image('test_image.jpg');

    // 模擬呼叫 API，注意路由和中介層授權
    $response = $this->withHeaders([
      'Authorization' => 'Basic ' . base64_encode('admin@example.com:admin'),
    ])->put('/api/articles/1', [
        'title' => '測試文章-改',
        'content' => '測試文章內容容容容-改',
        'img' => $file,
    ], ['CONTENT_TYPE' => 'multipart/form-data',]);

    // 驗證回傳狀態
    $response->assertStatus(200);

    // 驗證該檔案是否存到測試用 Storage
    Storage::disk('public')->assertExists('upload/' . $file->hashName());
  }

  public function test_delete_article()
  {
    // 模擬呼叫 API，注意路由和中介層授權
    $response = $this->withHeaders([
      'Authorization' => 'Basic ' . base64_encode('admin@example.com:admin'),
    ])->delete('/api/articles/2');

    // 驗證回傳狀態
    $response->assertStatus(200);
  }
}
