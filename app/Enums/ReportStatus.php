<?php

namespace App\Enums;

enum ReportStatus: string
{
    case Proses = 'proses';
    case Selesai = 'selesai';

    public function label(): string
    {
        return match ($this) {
            self::Proses => 'Proses',
            self::Selesai => 'Selesai',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Proses => 'badge-info',
            self::Selesai => 'badge-success',
        };
    }
}
