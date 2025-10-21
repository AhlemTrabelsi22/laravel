<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Question extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'title',
        'body',
        'category',          // Optional
        'tags',              // Optional JSON
        'views_count',
        'answers_count',
        'is_resolved',
        'best_answer_id',
    ];

    protected $casts = [
        'is_resolved' => 'boolean',
        'tags' => 'array',   // Auto-decode JSON to array
    ];

    // Relations
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function answers()
    {
        return $this->hasMany(Answer::class)->orderBy('created_at', 'asc');
    }

    public function bestAnswer()
    {
        return $this->belongsTo(Answer::class, 'best_answer_id');
    }

    // Optional: Accessor to auto-update answers_count (call after saving answers)
    public function getAnswersCountAttribute()
    {
        return $this->answers()->count();  // Or cache it via update() in Answer events
    }
}