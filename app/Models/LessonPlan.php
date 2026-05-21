<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LessonPlan extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'subject',
        'class',
        'pdf_path',
        'status',
        'feedback',
        'rating',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
