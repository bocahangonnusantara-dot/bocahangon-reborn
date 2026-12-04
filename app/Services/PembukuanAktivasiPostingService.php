<?php
namespace App\Services;

final class PembukuanAktivasiPostingService
{
    public const OPERASI = ['rekonsiliasi', 'penerimaan', 'koreksi', 'pembatalan', 'mutasi_titipan'];

    public function diminta(string $operasi): bool
    {
        return in_array($operasi, self::OPERASI, true)
            && config('pembukuan_posting.'.$operasi) === true;
    }

    public function diizinkan(string $operasi): bool
    {
        // Hard interlock: later stages must implement the actual atomic write path.
        return false;
    }

    public function tolak(string $operasi, string $pesan): never
    {
        throw new \InvalidArgumentException($pesan);
    }
}
