<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPagesRenderTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    private function admin(): User
    {
        return tap(User::factory()->create(), fn ($u) => $u->assignRole('super_admin'));
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/admin')->assertRedirect('/login');
    }

    public function test_admin_pages_render(): void
    {
        $admin = $this->admin();
        Article::factory()->for(Category::factory())->create(['author_id' => $admin->id]);

        $this->actingAs($admin)->get('/admin')->assertOk()->assertSee('Dashboard');
        $this->actingAs($admin)->get('/admin/articles')->assertOk()->assertSee('Artikel');
        $this->actingAs($admin)->get('/admin/articles/create')->assertOk()->assertSee('Tulis Artikel');
        $this->actingAs($admin)->get('/admin/categories')->assertOk()->assertSee('Kategori');
        $this->actingAs($admin)->get('/admin/tags')->assertOk()->assertSee('Tag');
        $this->actingAs($admin)->get('/admin/audit-logs')->assertOk()->assertSee('Audit Log');
    }

    public function test_author_cannot_access_audit_logs(): void
    {
        $author = tap(User::factory()->create(), fn ($u) => $u->assignRole('author'));
        $this->actingAs($author)->get('/admin/audit-logs')->assertForbidden();
    }

    public function test_login_throttle_is_active(): void
    {
        // 6 percobaan diizinkan, ke-7 kena throttle (429).
        for ($i = 0; $i < 6; $i++) {
            $this->post('/login', ['email' => 'x@y.z', 'password' => 'wrong']);
        }
        $this->post('/login', ['email' => 'x@y.z', 'password' => 'wrong'])->assertStatus(429);
    }
}
