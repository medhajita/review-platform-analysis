<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'content',
        'rating',
        'sentiment',
        'sentiment_score',
        'score',
        'topics',
        'analyzed_at',
    ];

    protected function casts(): array
    {
        return [
            'topics'       => 'array',
            'analyzed_at'  => 'datetime',
            'rating'       => 'integer',
            'sentiment_score' => 'float',
            'score'        => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
