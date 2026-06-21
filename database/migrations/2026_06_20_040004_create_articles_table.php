<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->string('title', 200);
            $table->string('slug')->unique();
            $table->string('excerpt', 320)->nullable();
            $table->longText('content');               // sanitized HTML (HTMLPurifier)
            $table->string('featured_image')->nullable();

            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->foreignId('author_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('editor_id')->nullable()->constrained('users')->nullOnDelete();

            // Workflow status (PRD §5)
            $table->enum('status', [
                'draft', 'pending_review', 'scheduled', 'published', 'archived', 'rejected',
            ])->default('draft');
            $table->text('review_note')->nullable();   // catatan revisi dari editor saat reject

            $table->timestamp('published_at')->nullable();
            $table->unsignedBigInteger('view_count')->default(0);
            $table->unsignedSmallInteger('reading_time')->default(1); // menit

            // SEO overrides (PRD §6.5)
            $table->string('meta_title')->nullable();
            $table->string('meta_description', 320)->nullable();

            $table->timestamps();
            $table->softDeletes();

            // Index untuk scalability (PRD §13)
            $table->index('status');
            $table->index('published_at');
            $table->index('category_id');
            $table->index(['status', 'published_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};
