<?php

namespace App\Services;

use Illuminate\Support\Str;

/**
 * Filter kata kasar sederhana untuk pre-screen komentar (PRD §17.3).
 * Bukan pengganti moderasi manusia — hanya menandai kandidat spam.
 */
class ProfanityFilter
{
    /** @var array<int,string> */
    protected array $words;

    public function __construct()
    {
        $this->words = array_map('mb_strtolower', config('news.profanity_words', []));
    }

    public function isEnabled(): bool
    {
        return (bool) config('news.profanity_filter', true);
    }

    /**
     * Apakah teks mengandung kata kasar? Menangani penyamaran dasar:
     * spasi penyela ("a n j i n g"), pengulangan huruf, dan leetspeak (4->a, 0->o, 1->i, 3->e, $->s).
     */
    public function contains(string $text): bool
    {
        if (! $this->isEnabled() || $this->words === []) {
            return false;
        }

        $normalized = $this->normalize($text);

        foreach ($this->words as $word) {
            $w = $this->normalize($word);
            if ($w !== '' && str_contains($normalized, $w)) {
                return true;
            }
        }

        return false;
    }

    /** Sensor kata kasar jadi tanda bintang (opsional, untuk tampilan). */
    public function censor(string $text): string
    {
        foreach ($this->words as $word) {
            $text = preg_replace_callback(
                '/'.preg_quote($word, '/').'/iu',
                fn ($m) => str_repeat('*', mb_strlen($m[0])),
                $text
            );
        }

        return $text;
    }

    protected function normalize(string $text): string
    {
        $text = mb_strtolower($text);
        // Leetspeak umum
        $text = strtr($text, ['4' => 'a', '0' => 'o', '1' => 'i', '3' => 'e', '5' => 's', '$' => 's', '@' => 'a']);
        // Hapus semua non-huruf (spasi/penyela/tanda baca) supaya "a n j i n g" -> "anjing"
        $text = preg_replace('/[^a-z]/u', '', $text);
        // Kompres huruf berulang (anjiiing -> anjing)
        $text = preg_replace('/(.)\1+/u', '$1', $text);

        return (string) $text;
    }
}
