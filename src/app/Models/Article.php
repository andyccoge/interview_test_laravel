<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
  protected $table = 'articles';

  protected $fillable = [
    'order_num',
    'img',
    'title',
    'content',
    'active',
  ];
  protected $dates = [
    'created_at',
    'updated_at',
  ];

  public function scopeActive($query)
  {
    return $query->where('active', '1');
  }
  public function scopeOrder($query)
  {
    return $query->orderBy('order_num', 'asc')->orderBy('id', 'desc');
  }
}
