<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItemReturn extends Model
{
    protected $table = 'returns';
    protected $guarded = [];

    protected function casts(): array { return ['tanggal_kembali_aktual' => 'date', 'is_terlambat' => 'boolean']; }
    public function borrowing() { return $this->belongsTo(Borrowing::class); }
    public function petugas() { return $this->belongsTo(User::class, 'petugas_id'); }
    public function details() { return $this->hasMany(ReturnDetail::class, 'return_id'); }
}
