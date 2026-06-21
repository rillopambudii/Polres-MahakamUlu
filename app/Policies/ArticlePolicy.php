<?php

namespace App\Policies;

use App\Models\Article;
use App\Models\User;

/**
 * Otorisasi per-resource (PRD §7). super_admin di-bypass via Gate::before,
 * jadi method di sini fokus pada aturan editor & author.
 */
class ArticlePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('articles.viewAny');
    }

    public function view(User $user, Article $article): bool
    {
        if ($user->can('articles.review')) {
            return true; // editor lihat semua
        }

        // Author hanya artikel miliknya (cegah IDOR)
        return $user->id === $article->author_id;
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('articles.create');
    }

    public function update(User $user, Article $article): bool
    {
        if (! $user->hasPermissionTo('articles.update')) {
            return false;
        }

        // Editor/Admin boleh edit semua artikel
        if ($user->can('articles.review')) {
            return true;
        }

        // Author hanya boleh edit artikel sendiri, dan hanya jika belum terbit/terjadwal
        return $user->id === $article->author_id
            && in_array($article->status->value, ['draft', 'rejected'], true);
    }

    public function delete(User $user, Article $article): bool
    {
        if (! $user->hasPermissionTo('articles.delete') && ! $user->can('articles.review')) {
            // Author boleh hapus draft sendiri saja
            return $user->id === $article->author_id
                && $article->status->value === 'draft'
                && $user->hasPermissionTo('articles.update');
        }

        return $user->hasPermissionTo('articles.delete');
    }

    /** Author submit artikel sendiri ke review. */
    public function submitReview(User $user, Article $article): bool
    {
        return $user->hasPermissionTo('articles.submit_review')
            && $user->id === $article->author_id
            && in_array($article->status->value, ['draft', 'rejected'], true);
    }

    /** Approve/reject — Editor & Super Admin only (PRD §11). */
    public function review(User $user, Article $article): bool
    {
        return $user->hasPermissionTo('articles.review');
    }

    /**
     * Publish langsung — hanya yang punya izin publish.
     * Inilah gerbang anti privilege-escalation: author TIDAK punya izin ini.
     */
    public function publish(User $user, Article $article): bool
    {
        return $user->hasPermissionTo('articles.publish');
    }

    public function restore(User $user, Article $article): bool
    {
        return $user->hasPermissionTo('articles.delete');
    }
}
