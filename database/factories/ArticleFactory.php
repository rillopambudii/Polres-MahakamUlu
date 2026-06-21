<?php

namespace Database\Factories;

use App\Enums\ArticleStatus;
use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Article>
 */
class ArticleFactory extends Factory
{
    protected $model = Article::class;

    /** Judul berita dummy bertema kepolisian (Bahasa Indonesia). */
    protected array $headlines = [
        'Pengedar Narkoba Ditangkap Langsung oleh Anggota Kepolisian',
        'Polres Mahulu Gelar Operasi Zebra, Puluhan Kendaraan Terjaring',
        'Bhabinkamtibmas Sambangi Warga untuk Tingkatkan Keamanan Lingkungan',
        'Polisi Bekuk Komplotan Pencuri Kendaraan Bermotor di Long Bagun',
        'Kapolres Mahulu Pimpin Apel Pengamanan Pilkada Serentak',
        'Tim Reskrim Ungkap Kasus Penipuan Online Berkedok Investasi',
        'Polres Mahulu Salurkan Bantuan Sembako bagi Warga Terdampak Banjir',
        'Operasi Lilin, Polisi Perketat Pengamanan Jalur Mudik Nataru',
        'Dua Pelaku Perjudian Diamankan dalam Razia di Ujoh Bilang',
        'Polisi Gagalkan Penyelundupan Kayu Ilegal di Perbatasan',
        'Satlantas Polres Mahulu Sosialisasikan Tertib Berlalu Lintas ke Sekolah',
        'Polres Mahulu Musnahkan Barang Bukti Narkoba Hasil Operasi',
    ];

    /** Kalimat ringkasan dummy bertema kepolisian. */
    protected array $leads = [
        'Petugas mengamankan sejumlah barang bukti dan langsung membawa pelaku ke Mapolres untuk pemeriksaan lebih lanjut.',
        'Kegiatan ini merupakan bagian dari upaya menjaga keamanan dan ketertiban masyarakat di wilayah hukum Polres Mahulu.',
        'Kapolres mengimbau masyarakat untuk tetap waspada dan segera melapor apabila menemukan aktivitas mencurigakan.',
        'Pelaku terancam jeratan pasal berlapis dengan ancaman hukuman penjara sesuai ketentuan yang berlaku.',
        'Aparat kepolisian terus melakukan penyelidikan untuk mengembangkan kasus dan memburu pelaku lain yang masih buron.',
    ];

    public function definition(): array
    {
        $id = fake('id_ID');
        $title = fake()->randomElement($this->headlines);
        $paragraphs = collect($id->paragraphs(rand(4, 8)))
            ->map(fn ($p) => '<p>'.e($p).'</p>')
            ->implode("\n");

        return [
            'title' => $title,
            'slug' => Str::slug($title).'-'.Str::random(5),
            'excerpt' => Str::limit(fake()->randomElement($this->leads), 160),
            'content' => $paragraphs,
            // Foto dummy: picsum.photos dengan seed acak agar stabil & relevan rasio 16:9.
            'featured_image' => 'https://picsum.photos/seed/polres-'.fake()->unique()->numberBetween(1, 99999).'/1200/675',
            'category_id' => Category::factory(),
            'author_id' => User::factory(),
            'editor_id' => null,
            'status' => ArticleStatus::Published,
            'published_at' => fake()->dateTimeBetween('-30 days', 'now'),
            'view_count' => fake()->numberBetween(0, 5000),
            'reading_time' => fake()->numberBetween(1, 12),
            'meta_title' => null,
            'meta_description' => null,
        ];
    }

    public function published(): static
    {
        return $this->state(fn () => [
            'status' => ArticleStatus::Published,
            'published_at' => fake()->dateTimeBetween('-30 days', 'now'),
        ]);
    }

    public function draft(): static
    {
        return $this->state(fn () => [
            'status' => ArticleStatus::Draft,
            'published_at' => null,
        ]);
    }

    public function scheduled(): static
    {
        return $this->state(fn () => [
            'status' => ArticleStatus::Scheduled,
            'published_at' => fake()->dateTimeBetween('+1 hour', '+10 days'),
        ]);
    }
}
