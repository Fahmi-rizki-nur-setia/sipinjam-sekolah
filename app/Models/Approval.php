<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Approval extends Model
{
    protected $guarded = [];

    protected function casts(): array { return ['waktu_keputusan' => 'datetime']; }
    public function petugas() { return $this->belongsTo(User::class, 'petugas_id'); }
}
