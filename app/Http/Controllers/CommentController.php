<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommentRequest;
use App\Models\Article;
use App\Services\ProfanityFilter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\RateLimiter;

class CommentController extends Controller
{
    public function store(StoreCommentRequest $request, Article $article, ProfanityFilter $filter): RedirectResponse
    {
        // Rate limit per IP (PRD §7).
        $key = 'comment:'.$request->ip();
        $cfg = config('news.comment_rate_limit');

        if (RateLimiter::tooManyAttempts($key, $cfg['max_attempts'])) {
            return back()
                ->withErrors(['content' => 'Terlalu banyak komentar. Coba lagi sebentar lagi.'])
                ->withInput();
        }
        RateLimiter::hit($key, $cfg['decay_seconds']);

        $data = $request->validated();

        // Auto-moderasi: kena filter -> spam; lolos -> pending (tetap wajib approve manual).
        $status = $filter->contains($data['content']) ? 'spam' : 'pending';

        $article->comments()->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'content' => $data['content'],
            'status' => $status,
            'ip_address' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 255),
        ]);

        $message = $status === 'spam'
            ? 'Komentar Anda ditinjau oleh moderator sebelum tampil.'
            : 'Komentar terkirim dan menunggu persetujuan moderator.';

        return back()->with('comment_status', $message);
    }
}
