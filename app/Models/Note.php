<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Note extends Model
{
    protected $fillable = [
        'user_id', 'course_id', 'title', 'exam_period',
        'platform', 'external_url', 'description',
        'upvotes_count', 'is_verified', 'verified_by',
    ];

    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function upvoters()
    {
        return $this->belongsToMany(User::class, 'note_upvotes');
    }
}