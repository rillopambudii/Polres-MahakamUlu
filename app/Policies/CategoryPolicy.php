<?php

namespace App\Policies;

use App\Models\Category;
use App\Models\User;

class CategoryPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('categories.manage');
    }

    public function manage(User $user): bool
    {
        return $user->hasPermissionTo('categories.manage');
    }

    public function update(User $user, Category $category): bool
    {
        return $user->hasPermissionTo('categories.manage');
    }

    public function delete(User $user, Category $category): bool
    {
        // Jangan biarkan hapus kategori yang masih punya artikel (jaga integritas).
        return $user->hasPermissionTo('categories.manage')
            && $category->articles()->doesntExist();
    }
}
