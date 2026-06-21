<?php

namespace Tests\Unit;

use App\Services\ProfanityFilter;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ProfanityFilterTest extends TestCase
{
    private ProfanityFilter $filter;

    protected function setUp(): void
    {
        parent::setUp();
        config(['news.profanity_filter' => true]);
        $this->filter = new ProfanityFilter;
    }

    /** @return array<string,array{0:string}> */
    public static function profaneProvider(): array
    {
        return [
            'plain' => ['dasar anjing kamu'],
            'spaced' => ['a n j i n g lo'],
            'repeated' => ['anjiiing banget'],
            'leetspeak' => ['4njing tenan'],
            'uppercase' => ['BANGSAT kali'],
        ];
    }

    #[DataProvider('profaneProvider')]
    public function test_detects_profanity(string $text): void
    {
        $this->assertTrue($this->filter->contains($text));
    }

    /** @return array<string,array{0:string}> */
    public static function cleanProvider(): array
    {
        return [
            'normal' => ['Terima kasih atas beritanya, sangat informatif.'],
            'cokelat false positive' => ['Saya suka cokelat dan kue.'],
            'pantai false positive' => ['Liburan ke pantai sangat menyenangkan.'],
            'asuransi false positive' => ['Premi asuransi naik tahun ini.'],
        ];
    }

    #[DataProvider('cleanProvider')]
    public function test_allows_clean_text(string $text): void
    {
        $this->assertFalse($this->filter->contains($text));
    }

    public function test_disabled_filter_never_flags(): void
    {
        config(['news.profanity_filter' => false]);
        $filter = new ProfanityFilter;
        $this->assertFalse($filter->contains('dasar anjing'));
    }
}
