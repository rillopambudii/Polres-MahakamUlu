<?php

namespace App\Enums;

enum ArticleStatus: string
{
    case Draft = 'draft';
    case PendingReview = 'pending_review';
    case Scheduled = 'scheduled';
    case Published = 'published';
    case Archived = 'archived';
    case Rejected = 'rejected';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draf',
            self::PendingReview => 'Menunggu Review',
            self::Scheduled => 'Terjadwal',
            self::Published => 'Terbit',
            self::Archived => 'Diarsipkan',
            self::Rejected => 'Ditolak',
        };
    }

    /** Tailwind badge classes per status (admin UI). */
    public function badgeClasses(): string
    {
        return match ($this) {
            self::Draft => 'bg-gray-100 text-gray-700',
            self::PendingReview => 'bg-amber-100 text-amber-800',
            self::Scheduled => 'bg-blue-100 text-blue-800',
            self::Published => 'bg-green-100 text-green-800',
            self::Archived => 'bg-slate-200 text-slate-700',
            self::Rejected => 'bg-red-100 text-red-800',
        };
    }

    /** @return array<int,array{value:string,label:string}> */
    public static function options(): array
    {
        return array_map(
            fn (self $s) => ['value' => $s->value, 'label' => $s->label()],
            self::cases()
        );
    }
}
