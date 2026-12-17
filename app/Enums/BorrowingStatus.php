<?php

namespace App\Enums;

enum BorrowingStatus: string
{
    case DRAFT = 'draft';
    case MENUNGGU_PERSETUJUAN = 'menunggu_persetujuan';
    case DISETUJUI = 'disetujui';
    case DITOLAK = 'ditolak';
    case SIAP_DIAMBIL = 'siap_diambil';
    case SEDANG_DIPINJAM = 'sedang_dipinjam';
    case SELESAI = 'selesai';
    case DIBATALKAN = 'dibatalkan';

    public function label(): string
    {
        return match ($this) {
            self::DRAFT => 'Draft',
            self::MENUNGGU_PERSETUJUAN => 'Menunggu Persetujuan',
            self::DISETUJUI => 'Disetujui',
            self::DITOLAK => 'Ditolak',
            self::SIAP_DIAMBIL => 'Siap Diambil',
            self::SEDANG_DIPINJAM => 'Sedang Dipinjam',
            self::SELESAI => 'Selesai',
            self::DIBATALKAN => 'Dibatalkan',
        };
    }

    public function badgeColor(): string
    {
        return match ($this) {
            self::DRAFT => 'bg-gray-100 text-gray-700 border-gray-300',
            self::MENUNGGU_PERSETUJUAN => 'bg-[#F4CD75]/35 text-[#164E63] border-[#F4CD75]',
            self::DISETUJUI, self::SIAP_DIAMBIL => 'bg-[#B9E4EF]/60 text-[#164E63] border-[#65B8D0]',
            self::SEDANG_DIPINJAM => 'bg-[#237C9B] text-white border-[#164E63]',
            self::SELESAI => 'bg-[#A6C9AE]/40 text-[#164E63] border-[#A6C9AE]',
            self::DITOLAK, self::DIBATALKAN => 'bg-[#EF927E]/30 text-[#7f1d1d] border-[#EF927E]',
        };
    }
}
