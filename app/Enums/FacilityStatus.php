<?php

namespace App\Enums;

enum FacilityStatus: string
{
    case Tersedia = 'tersedia';
    case TidakTersedia = 'tidak_tersedia';

    public function label(): string
    {
        return match ($this) {
            self::Tersedia => 'Tersedia',
            self::TidakTersedia => 'Tidak Tersedia',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Tersedia => 'badge-success',
            self::TidakTersedia => 'badge-danger',
        };
    }
}
