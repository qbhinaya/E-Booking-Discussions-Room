<?php

namespace App\Enums;

enum Role: string
{
    case Mahasiswa = 'mahasiswa';
    case Pengelola = 'pengelola';
    case Admin = 'admin';

    public function label(): string
    {
        return match ($this) {
            self::Mahasiswa => 'Mahasiswa',
            self::Pengelola => 'Pengelola',
            self::Admin => 'Administrator',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Mahasiswa => 'badge-info',
            self::Pengelola => 'badge-warning',
            self::Admin => 'badge-danger',
        };
    }

    public function badgeLabel(): string
    {
        return match ($this) {
            self::Mahasiswa => 'Mahasiswa Aktif',
            self::Pengelola => 'Pengelola Aktif',
            self::Admin => 'Full Access',
        };
    }
}
