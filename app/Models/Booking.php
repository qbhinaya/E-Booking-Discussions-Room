<?php

namespace App\Models;

use App\Enums\BookingStatus;
use Database\Factories\BookingFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'room_id',
    'tanggal',
    'jam_mulai',
    'jam_selesai',
    'status',
    'reviewed_by',
    'rejection_reason',
])]
class Booking extends Model
{
    /** @use HasFactory<BookingFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'status' => BookingStatus::class,
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    #[Scope]
    protected function overlapping(Builder $query, int $roomId, string $tanggal, string $jamMulai, string $jamSelesai): Builder
    {
        return $query->where('room_id', $roomId)
            ->whereDate('tanggal', $tanggal)
            ->where('status', BookingStatus::Disetujui)
            ->where('jam_mulai', '<', $jamSelesai)
            ->where('jam_selesai', '>', $jamMulai);
    }

    protected function code(): Attribute
    {
        return Attribute::get(
            fn (): string => sprintf(
                'BK-%s-%03d',
                $this->created_at?->format('Ymd') ?? now()->format('Ymd'),
                $this->id,
            ),
        );
    }

    public function tanggalLabel(): string
    {
        $months = [
            1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
            'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des',
        ];

        return $this->tanggal->format('d').' '.$months[(int) $this->tanggal->format('n')].' '.$this->tanggal->format('Y');
    }

    public function jamMulaiLabel(): string
    {
        return substr((string) $this->jam_mulai, 0, 5);
    }

    public function jamSelesaiLabel(): string
    {
        return substr((string) $this->jam_selesai, 0, 5);
    }
}
