<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            // Artikel
            'articles.viewAny', 'articles.view', 'articles.create', 'articles.update',
            'articles.delete', 'articles.submit_review', 'articles.review', 'articles.publish',
            // Taksonomi
            'categories.manage', 'tags.manage',
            // Komentar
            'comments.moderate',
            // Konten instansi (visi-misi, pejabat, galeri)
            'content.manage',
            // Administrasi
            'users.manage', 'roles.manage', 'audit.view',
        ];

        foreach ($permissions as $name) {
            Permission::findOrCreate($name, 'web');
        }

        // super_admin: di-bypass lewat Gate::before, tapi tetap diberi semua permission eksplisit.
        $superAdmin = Role::findOrCreate('super_admin', 'web');
        $superAdmin->syncPermissions(Permission::all());

        $editor = Role::findOrCreate('editor', 'web');
        $editor->syncPermissions([
            'articles.viewAny', 'articles.view', 'articles.create', 'articles.update',
            'articles.delete', 'articles.submit_review', 'articles.review', 'articles.publish',
            'categories.manage', 'tags.manage', 'comments.moderate', 'content.manage',
        ]);

        $author = Role::findOrCreate('author', 'web');
        $author->syncPermissions([
            'articles.viewAny', 'articles.view', 'articles.create',
            'articles.update', 'articles.submit_review',
        ]);

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
