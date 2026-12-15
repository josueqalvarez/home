<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'category',
        'excerpt',
        'description',
        'date',
        'read_time',
        'featured',
        'sections',
        'image',
        'published',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'read_time' => 'integer',
            'featured' => 'boolean',
            'sections' => 'array',
            'published' => 'boolean',
            'published_at' => 'datetime',
        ];
    }
}