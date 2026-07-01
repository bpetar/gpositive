<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Article extends Model
{
    protected $fillable = [
        'title',
        'description',
        'price',
        'image',
        'category',
        'video',
        'body',
        'author_id',
        'course_id',
    ];

    public function author(): BelongsTo
    {
        return $this->belongsTo(Author::class);
    }

    public function scopeForHome($query)
    {
        return $query->whereNotIn('category', ['text', 'program']);
    }

    public function scopeCategoryText($query)
    {
        return $query->where('category', 'text');
    }

    public function scopeCategoryProgram($query)
    {
        return $query->where('category', 'program');
    }
}
