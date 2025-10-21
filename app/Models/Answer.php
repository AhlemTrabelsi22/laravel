<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Answer extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'question_id',
        'user_id',
        'body',
        'is_best',
        'likes_count',
    ];

    protected $casts = [
        'is_best' => 'boolean',
    ];

    // Relations
    public function question()
    {
        return $this->belongsTo(Question::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Optional: Accessor for likes_count (expand to pivot table later)
    public function getLikesCountAttribute()
    {
        return $this->attributes['likes_count'] ?? 0;  // Or query if using likes table
    }
}