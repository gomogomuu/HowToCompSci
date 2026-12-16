<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Note extends Model
{
    protected $fillable = [
        'user_id', 'course_id', 'semester', 'title', 'exam_period',
        'platform', 'external_url', 'description',
        'upvotes_count', 'is_verified', 'is_pinned', 'verified_by',
    ];

    protected function casts(): array
    {
        return [
            'is_verified' => 'boolean',
            'is_pinned'   => 'boolean',
        ];
    }

    protected function courseLabel(): Attribute
    {
        return Attribute::get(function () {
            if ($this->course) {
                return $this->course->code;
            }

            return 'SEM '.str_pad((string) ($this->semester ?? ''), 2, '0', STR_PAD_LEFT);
        });
    }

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
