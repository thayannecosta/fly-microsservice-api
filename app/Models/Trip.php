<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Trip extends Model
{
    protected $fillable = [
        'destination', 'start_at', 'end_at', 'status','user_id', 'approved_at', 'canceled_at'
    ];
    protected $casts = [
        'start_at' => 'datetime',
        'end_at' => 'datetime',
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }
}
