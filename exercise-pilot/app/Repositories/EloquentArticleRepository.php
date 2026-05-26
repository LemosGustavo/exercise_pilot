<?php

namespace App\Repositories;

use App\Models\Article;
use App\Repositories\ArticleRepositoryInterface;

class EloquentArticleRepository implements ArticleRepositoryInterface
{
    public function all()
    {
        return Article::with('user')->latest()->paginate(15);
    }

    public function find(int $id): ?Article
    {
        return Article::with('categories', 'user')->find($id);
    }

    public function create(array $data): Article
    {
        $article = Article::create($data);

        if (isset($data['categories'])) {
            $article->categories()->sync($data['categories']);
        }

        return $article;
    }

    public function update(Article $article, array $data): bool
    {
        $updated = $article->update($data);

        if ($updated && isset($data['categories'])) {
            $article->categories()->sync($data['categories']);
        }

        return $updated;
    }

    public function delete(Article $article): bool
    {
        return $article->delete();
    }
}
