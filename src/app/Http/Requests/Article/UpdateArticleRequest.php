<?php
namespace App\Http\Requests\Article;

use App\Http\Requests\ApiRequest;
use Illuminate\Validation\Rule;
use App\Enums\ArticleActive;

class UpdateArticleRequest extends ApiRequest
{
  /**
   * Determine if the user is authorized to make this request.
   */
  public function authorize(): bool
  {
    return true;
  }

  /**
   * Get the validation rules that apply to the request.
   *
   * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
   */
  public function rules(): array
  {
    return [
      'order_num' => 'sometimes|numeric',
      'title' => 'sometimes|string|max:255',
      'content' => 'sometimes|string',
      'active' => ['sometimes', Rule::enum(ArticleActive::class)],
      'img' => 'sometimes|file|image|mimes:jpeg,png,jpg,gif|max:2048', // 2MB
    ];
  }
}
