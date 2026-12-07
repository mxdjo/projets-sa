<?php

namespace App\Policies;

use App\Models\Article;
use App\Models\User;

/** L'administrateur gère tout ; un contributeur ne gère que ses propres articles. */
class ArticlePolicy
{
    public function update(User $user, Article $article): bool
    {
        return $user->estAdmin() || $article->user_id === $user->id;
    }

    public function delete(User $user, Article $article): bool
    {
        return $this->update($user, $article);
    }
}
