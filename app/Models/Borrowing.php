<?php

namespace App\Models;

use App\Enums\BorrowingStatus;
use Illuminate\Database\Eloquent\Model;

class Borrowing extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'tanggal_pinjam' => 'date',
            'estimasi_kembali' => 'date',
            'tanggal_selesai' => 'date',
            'status' => BorrowingStatus::class,
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function details()
    {
        return $this->hasMany(BorrowingDetail::class);
    }

    public function approval()
    {
        return $this->hasOne(Approval::class);
    }

    public function handover()
    {
        return $this->hasOne(Handover::class);
    }

    public function returns()
    {
        return $this->hasMany(ItemReturn::class, 'borrowing_id')->latest();
    }

    public function isOverdue(): bool
    {
        return $this->status === BorrowingStatus::SEDANG_DIPINJAM
            && now()->startOfDay()->gt($this->estimasi_kembali);
    }
}
