<?php

namespace App\Policies;

use App\Models\Comment;
use App\Models\User;

class CommentPolicy
{
    public function moderate(User $user): bool
    {
        return $user->hasPermissionTo('comments.moderate');
    }

    public function update(User $user, Comment $comment): bool
    {
        return $user->hasPermissionTo('comments.moderate');
    }

    public function delete(User $user, Comment $comment): bool
    {
        return $user->hasPermissionTo('comments.moderate');
    }
}
