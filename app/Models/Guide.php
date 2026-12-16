<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guide extends Model
{
    protected $fillable = [
        'title', 'slug', 'category', 'reading_time',
        'summary', 'content_markdown', 'is_optional', 'sort_order',
    ];
}