<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Survey extends Model
{
    protected $fillable = [
    'user_id',
    'ease_of_use',
    'system_performance',
    'usefulness',
    'feedback'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
