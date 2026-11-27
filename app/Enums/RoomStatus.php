<?php

namespace App\Enums;

enum RoomStatus: string
{
    case Tersedia = 'tersedia';
    case Perbaikan = 'perbaikan';

    public function label(): string
    {
        return match ($this) {
            self::Tersedia => 'Tersedia',
            self::Perbaikan => 'Perbaikan',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Tersedia => 'badge-success',
            self::Perbaikan => 'badge-danger',
        };
    }
}
