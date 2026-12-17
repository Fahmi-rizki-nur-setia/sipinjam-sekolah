<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    protected $guarded = [];

    protected function casts(): array { return $this->table === 'activity_logs' ? ['data_perubahan' => 'array'] : []; }
    public function user() { return $this->belongsTo(User::class); }
}
