<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ArticleCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'display_order',
        'is_active',
    ];

    public function articles()
    {
        return $this->hasMany(Article::class, 'category_id')->orderBy('display_order');
    }
}
