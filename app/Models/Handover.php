<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Handover extends Model
{
    protected $guarded = [];

    protected function casts(): array { return ['waktu_penyerahan' => 'datetime']; }
    public function petugas() { return $this->belongsTo(User::class, 'petugas_id'); }
}
