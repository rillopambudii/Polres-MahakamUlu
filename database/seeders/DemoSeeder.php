<?php

namespace Database\Seeders;

use App\Enums\ArticleStatus;
use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        // ── Users + roles ────────────────────────────────────────────────────
        $admin = User::firstOrCreate(
            ['email' => 'admin@portalberita.test'],
            ['name' => 'Super Admin', 'password' => Hash::make('password'), 'is_active' => true]
        );
        $admin->syncRoles('super_admin');

        $editor = User::firstOrCreate(
            ['email' => 'editor@portalberita.test'],
            ['name' => 'Rina Editor', 'password' => Hash::make('password'), 'is_active' => true]
        );
        $editor->syncRoles('editor');

        $author = User::firstOrCreate(
            ['email' => 'penulis@portalberita.test'],
            ['name' => 'Budi Kontributor', 'password' => Hash::make('password'), 'is_active' => true]
        );
        $author->syncRoles('author');

        // ── Kategori (hierarki 1 level) ──────────────────────────────────────
        $categories = collect([
            ['Nasional', '#1d44e0'],
            ['Daerah', '#0f9d58'],
            ['Hukum & Kriminal', '#d64c52'],
            ['Olahraga', '#e0b84d'],
            ['Teknologi', '#7c3aed'],
        ])->map(fn ($c) => Category::firstOrCreate(
            ['slug' => \Illuminate\Support\Str::slug($c[0])],
            ['name' => $c[0], 'color' => $c[1]]
        ));

        // ── Tag ──────────────────────────────────────────────────────────────
        $tags = collect(['pemerintah', 'masyarakat', 'ekonomi', 'pendidikan', 'kesehatan', 'kamtibmas'])
            ->map(fn ($t) => Tag::firstOrCreate(
                ['slug' => \Illuminate\Support\Str::slug($t)],
                ['name' => ucfirst($t)]
            ));

        // ── Artikel ──────────────────────────────────────────────────────────
        Article::factory(24)
            ->published()
            ->recycle($categories)
            ->state(fn () => [
                'author_id' => $author->id,
                'editor_id' => $editor->id,
            ])
            ->create()
            ->each(fn (Article $a) => $a->tags()->sync(
                $tags->random(rand(1, 3))->pluck('id')->all()
            ));

        // Beberapa draft & terjadwal untuk menguji workflow
        Article::factory(4)->draft()->recycle($categories)
            ->state(fn () => ['author_id' => $author->id])->create();

        Article::factory(3)->scheduled()->recycle($categories)
            ->state(fn () => ['author_id' => $author->id, 'editor_id' => $editor->id])->create();

        Article::factory(2)->recycle($categories)
            ->state(fn () => ['author_id' => $author->id, 'status' => ArticleStatus::PendingReview, 'published_at' => null])
            ->create();

        // ── Komentar contoh (untuk menguji moderasi) ─────────────────────────
        $sample = Article::where('status', ArticleStatus::Published)->take(3)->get();
        foreach ($sample as $article) {
            $article->comments()->createMany([
                ['name' => 'Andi Wijaya', 'email' => 'andi@example.com', 'content' => 'Beritanya sangat informatif, terima kasih.', 'status' => 'approved'],
                ['name' => 'Siti Rahma', 'email' => 'siti@example.com', 'content' => 'Mohon liputan lanjutannya ya.', 'status' => 'pending'],
                ['name' => 'Spammer', 'email' => 'spam@example.com', 'content' => 'dasar anjing tidak berguna', 'status' => 'spam', 'ip_address' => '203.0.113.7'],
            ]);
        }

        // Foto tambahan untuk beberapa artikel
        foreach ($sample as $article) {
            foreach (range(1, 3) as $n) {
                $article->photos()->create([
                    'path' => 'https://picsum.photos/seed/artfoto-'.$article->id.'-'.$n.'/1200/675',
                    'caption' => 'Dokumentasi kegiatan '.$n,
                    'sort_order' => $n,
                ]);
            }
        }

        // ── Visi & Misi ──────────────────────────────────────────────────────
        \App\Models\Setting::set('profil.visi',
            'Terwujudnya Polres Mahakam Ulu yang profesional, modern, dan terpercaya guna mendukung terciptanya keamanan dan ketertiban masyarakat.');
        \App\Models\Setting::set('profil.misi', json_encode([
            'Memberikan pelayanan kepolisian yang prima, cepat, dan transparan.',
            'Meningkatkan keamanan dan ketertiban di wilayah Mahakam Ulu.',
            'Menegakkan hukum secara profesional dan berkeadilan.',
            'Membangun kemitraan dengan masyarakat (community policing).',
        ], JSON_UNESCAPED_UNICODE));

        // ── Pejabat Utama ────────────────────────────────────────────────────
        $pejabat = [
            ['Kapolres Mahakam Ulu', 'Kapolres'],
            ['Wakapolres Mahakam Ulu', 'Wakapolres'],
            ['Kabag Operasional', 'Kabag Ops'],
            ['Kasat Reskrim', 'Kasat Reskrim'],
            ['Kasat Lantas', 'Kasat Lantas'],
            ['Kasat Intelkam', 'Kasat Intelkam'],
        ];
        foreach ($pejabat as $i => [$name, $position]) {
            \App\Models\Official::firstOrCreate(['name' => $name], [
                'position' => $position,
                'photo' => 'https://picsum.photos/seed/pejabat-'.$i.'/480/600',
                'sort_order' => $i,
            ]);
        }

        // ── Galeri kegiatan ──────────────────────────────────────────────────
        $galeri = [
            ['Apel Gabungan Pengamanan Pilkada', 'Personel mengikuti apel gabungan persiapan pengamanan Pilkada serentak.'],
            ['Bakti Sosial di Long Bagun', 'Kegiatan bakti sosial dan pembagian sembako kepada warga.'],
            ['Operasi Zebra 2026', 'Sosialisasi dan penindakan tertib berlalu lintas di jalan utama.'],
            ['Sambang Bhabinkamtibmas', 'Bhabinkamtibmas menyambangi warga untuk menjaga kamtibmas.'],
            ['Pemusnahan Barang Bukti', 'Pemusnahan barang bukti hasil operasi penegakan hukum.'],
            ['Latihan Menembak Rutin', 'Anggota mengikuti latihan menembak untuk menjaga kesiapsiagaan.'],
        ];
        foreach ($galeri as $i => [$title, $desc]) {
            \App\Models\Gallery::firstOrCreate(['title' => $title], [
                'description' => $desc,
                'photo' => 'https://picsum.photos/seed/galeri-'.$i.'/1200/675',
                'taken_at' => now()->subDays(($i + 1) * 5),
                'sort_order' => $i,
            ]);
        }
    }
}
