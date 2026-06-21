# Portal Berita — Modul News (Laravel 13)

Modul CMS Portal Berita siap-pakai & reusable untuk produk dashboard. Dibangun
sesuai PRD "Fitur Portal Berita v1.0".

**Stack:** Laravel 13 · Livewire 4 (admin) · Blade (publik) · Tailwind 4 · Alpine.js · SQLite (default, ganti ke MySQL bila perlu).

---

## 1. Instalasi cepat (target reusability < 1 hari kerja)

```bash
# 1. Dependensi
composer install
npm install

# 2. Environment
cp .env.example .env
php artisan key:generate

# 3. Database + data demo (role, user, kategori, artikel, komentar)
php artisan migrate --seed

# 4. Storage symlink (gambar artikel)
php artisan storage:link

# 5. Build aset
npm run build      # atau: npm run dev (mode pengembangan)

# 6. Jalankan
php artisan serve
```

### Akun demo (dari seeder)

| Peran        | Email                        | Password   |
|--------------|------------------------------|------------|
| Super Admin  | admin@portalberita.test      | `password` |
| Editor       | editor@portalberita.test     | `password` |
| Author       | penulis@portalberita.test    | `password` |

- Panel admin: `/admin` · Halaman publik: `/berita`

---

## 2. Cron (scheduling & sitemap)

Tambahkan satu cron di server agar artikel terjadwal otomatis tayang + sitemap ter-update:

```cron
* * * * * cd /path/ke/proyek && php artisan schedule:run >> /dev/null 2>&1
```

Perintah terkait (bisa dijalankan manual):

```bash
php artisan articles:publish-scheduled   # terbitkan artikel scheduled yang sudah waktunya
php artisan berita:sitemap               # generate public/sitemap.xml
```

---

## 3. Peran & alur editorial

```
DRAFT → (submit) PENDING REVIEW → (editor approve) PUBLISHED / SCHEDULED
                          ↘ (editor reject + catatan) → DRAFT (penulis revisi)
PUBLISHED → (editor) ARCHIVED
```

- **Author** hanya bisa menyimpan **draft** & submit review — **tidak bisa** publish langsung
  (diblok di Form Request + `ArticlePolicy`, bukan hanya disembunyikan di UI).
- **Editor**: approve/reject/publish semua artikel, kelola kategori/tag/komentar.
- **Super Admin**: semua akses + audit log (di-bypass via `Gate::before`).

---

## 4. Moderasi komentar (jawaban Open Question PRD §17.3)

**Auto-moderasi dipakai sebagai pre-screen, manual review tetap wajib (no auto-approve):**

1. Komentar masuk → honeypot + rate-limit per IP.
2. `ProfanityFilter` cek kata kasar (mendeteksi spasi penyela `a n j i n g`,
   leetspeak `4njing`, huruf berulang `anjiiing`).
3. Kena filter → status **`spam`** (tidak membebani antrian editor).
4. Lolos → status **`pending`** → **wajib di-approve manual** di `/admin/comments`.

Atur daftar kata & toggle di `config/news.php` (atau `.env`: `NEWS_PROFANITY_FILTER`).
Token sangat pendek sengaja dihindari untuk cegah false-positive (cokelat/pantai/asuransi).

> Komentar adalah fitur backend siap-pakai; form publik sudah disertakan di halaman artikel.

---

## 5. Keamanan (ringkasan checklist OWASP — PRD §7)

| Risiko | Mitigasi di kode |
|--------|------------------|
| XSS konten rich-text | `mews/purifier` profil `news` (whitelist tag, iframe aman) di Form Request & komponen editor |
| SQL Injection | 100% Eloquent/Query Builder berparameter |
| Mass assignment | `$fillable` ketat di semua model |
| Akses tak sah / IDOR | `ArticlePolicy`/`CategoryPolicy`/`CommentPolicy` + `permission` middleware; `authorize()` di tiap aksi |
| Privilege escalation | Author tak bisa set `published` (validasi Form Request + Policy + service, berlapis) |
| CSRF | Token Laravel default di semua form |
| Upload berbahaya | Validasi MIME nyata + `intervention/image` crop 16:9 → re-encode WebP + nama UUID |
| Brute-force login | `throttle:6,1` + cek `is_active` + regenerate session ID saat login |
| Session hijacking | `secure`/`http_only`/`same_site` (lihat `.env`), `SESSION_ENCRYPT=true` |
| Spam komentar | Honeypot + rate-limit per IP + filter profanity + moderasi manual |
| Stack trace bocor | `APP_DEBUG=false` di production + halaman error 403/404/419/429/500 ber-branding |

Jalankan rutin: `composer audit`.

---

## 6. Struktur kode utama

```
app/
  Enums/ArticleStatus.php            Status workflow + label + badge
  Models/                            Article, Category, Tag, Comment, ArticleRevision, User
  Policies/                          ArticlePolicy, CategoryPolicy, CommentPolicy
  Http/Requests/                     StoreArticleRequest, UpdateArticleRequest, StoreCommentRequest
  Http/Controllers/                  BeritaController (publik), CommentController, Auth/LoginController
  Services/                          ArticleService (workflow+transaksi+revisi), ProfanityFilter
  Livewire/Admin/                    Dashboard, Articles, Categories, Tags, Comments, AuditLog
  Console/Commands/                  PublishScheduledArticles, GenerateSitemap
  Observers/ArticleObserver.php      Invalidasi cache listing saat artikel berubah
resources/views/
  berita/                            index, list, show, rss (publik, gaya editorial premium)
  components/                        public-layout, seo, article-card, category-badge, empty-state
  livewire/admin/                    UI panel admin
config/news.php                      Pengaturan moderasi & daftar kata kasar
```

---

## 7. SEO

- Meta title/description override (fallback judul/excerpt) · canonical · Open Graph · Twitter Card.
- JSON-LD `NewsArticle` otomatis (komponen `<x-seo>`).
- Sitemap XML (`berita:sitemap`) · RSS feed (`/berita/rss`) · URL bersih `/berita/{kategori}/{slug}`.

---

## 8. Pengujian

```bash
php artisan test
```

Mencakup: workflow editorial, blok privilege-escalation, IDOR, sanitasi XSS,
penerbitan terjadwal, render halaman publik, filter profanity, & moderasi komentar.

---

## 9. Catatan produksi

- Set `APP_DEBUG=false`, `APP_ENV=production`, `SESSION_SECURE_COOKIE=true` (HTTPS).
- Untuk dataset besar: ganti `SCOUT_DRIVER=meilisearch` dan `CACHE_STORE=redis`.
- Ganti palet brand di `resources/css/app.css` blok `@theme` (warna `--color-brand-*`, `--color-accent`).
