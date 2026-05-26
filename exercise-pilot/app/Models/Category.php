<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['name', 'description', 'status'])]
class Category extends Model {
    public function articles(): BelongsToMany {
        return $this->belongsToMany(Article::class, 'article_category');
    }
}
