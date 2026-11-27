<?php

namespace App\Enums;

/**
 * Status permohonan surat tugas beserta aturan transisinya (state machine).
 */
enum StatusPermohonan: string
{
    case Draft = 'draft';
    case Diajukan = 'diajukan';
    case Revisi = 'revisi';
    case Diverifikasi = 'diverifikasi';
    case Disetujui = 'disetujui';
    case Ditolak = 'ditolak';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draf',
            self::Diajukan => 'Diajukan',
            self::Revisi => 'Perlu Revisi',
            self::Diverifikasi => 'Diverifikasi',
            self::Disetujui => 'Disetujui',
            self::Ditolak => 'Ditolak',
        };
    }

    /** Kelas Tailwind untuk badge (warna sesuai PRD 9.2). */
    public function kelasBadge(): string
    {
        return match ($this) {
            self::Draft => 'bg-status-draf-bg text-status-draf-fg',
            self::Diajukan => 'bg-status-diajukan-bg text-status-diajukan-fg',
            self::Revisi => 'bg-status-revisi-bg text-status-revisi-fg',
            self::Diverifikasi => 'bg-status-diverifikasi-bg text-status-diverifikasi-fg',
            self::Disetujui => 'bg-status-disetujui-bg text-status-disetujui-fg',
            self::Ditolak => 'bg-status-ditolak-bg text-status-ditolak-fg',
        };
    }

    public function ikon(): string
    {
        return match ($this) {
            self::Draft => 'file',
            self::Diajukan => 'clock',
            self::Revisi => 'alert-triangle',
            self::Diverifikasi => 'shield-check',
            self::Disetujui => 'check-circle',
            self::Ditolak => 'x-circle',
        };
    }

    /** Status tujuan yang sah dari status ini. */
    public function transisiSah(): array
    {
        return match ($this) {
            self::Draft => [self::Diajukan],
            self::Diajukan => [self::Revisi, self::Diverifikasi],
            self::Revisi => [self::Diajukan],
            self::Diverifikasi => [self::Disetujui, self::Ditolak],
            self::Disetujui, self::Ditolak => [],
        };
    }

    public function bisaKe(self $tujuan): bool
    {
        return in_array($tujuan, $this->transisiSah(), true);
    }

    /** Label untuk nilai string bebas (termasuk "dibatalkan" di riwayat). */
    public static function labelDari(?string $nilai): string
    {
        if ($nilai === null) {
            return '-';
        }
        if ($nilai === 'dibatalkan') {
            return 'Dibatalkan';
        }
        if ($nilai === 'terbit') {
            return 'Surat Terbit';
        }

        return self::tryFrom($nilai)?->label() ?? ucfirst($nilai);
    }

    public static function pilihan(): array
    {
        return collect(self::cases())->mapWithKeys(fn ($s) => [$s->value => $s->label()])->all();
    }
}
