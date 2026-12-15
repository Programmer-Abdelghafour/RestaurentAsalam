<?php

namespace App\Models;

use App\Enums\ReservationStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'full_name',
        'phone',
        'email',
        'reservation_date',
        'reservation_time',
        'guests',
        'special_requests',
    ];

    protected $attributes = [
        'status' => 'pending',
    ];

    protected function casts(): array
    {
        return [
            'reservation_date' => 'date',
            'guests' => 'integer',
            'status' => ReservationStatus::class,
            'handled_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Reservation $reservation) {
            $reservation->reference ??= static::generateReference();
        });
    }

    public static function generateReference(): string
    {
        do {
            $reference = 'GR-'.strtoupper(Str::random(6));
        } while (static::where('reference', $reference)->exists());

        return $reference;
    }

    public function transitionTo(ReservationStatus $status, ?string $note = null): void
    {
        $this->status = $status;
        $this->admin_note = $note ?? $this->admin_note;
        $this->handled_at = now();
        $this->save();
    }

    public function scopeStatus(Builder $query, ReservationStatus $status): Builder
    {
        return $query->where('status', $status->value);
    }

    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->whereDate('reservation_date', '>=', today());
    }

    protected function timeLabel(): Attribute
    {
        return Attribute::get(fn () => substr((string) $this->reservation_time, 0, 5));
    }
}
