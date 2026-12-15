<?php

namespace App\Enums;

enum ReservationStatus: string
{
    case Pending = 'pending';
    case Confirmed = 'confirmed';
    case Rejected = 'rejected';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'En attente',
            self::Confirmed => 'Confirmée',
            self::Rejected => 'Refusée',
            self::Cancelled => 'Annulée',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::Pending => 'bg-gold-500/10 text-gold-400 ring-gold-500/30',
            self::Confirmed => 'bg-emerald-500/10 text-emerald-400 ring-emerald-500/30',
            self::Rejected => 'bg-red-500/10 text-red-400 ring-red-500/30',
            self::Cancelled => 'bg-zinc-500/10 text-zinc-400 ring-zinc-500/30',
        };
    }

    public function chartColor(): string
    {
        return match ($this) {
            self::Pending => '#d4a64a',
            self::Confirmed => '#3f8f6b',
            self::Rejected => '#b4554b',
            self::Cancelled => '#7c8a83',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
