<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = [
        'code',
        'name',
        'semester',
        'scu',
        'class_type',
        'language',
        'ide',
        'extensions',
        'libraries',
        'syllabus_topics',
        'description',
        'gradebook',
    ];

    protected $casts = [
        'gradebook' => 'array',
        'extensions' => 'array',
        'libraries' => 'array',
        'syllabus_topics' => 'array',
    ];

    public function tools()
    {
        return $this->belongsToMany(Tool::class, 'course_tool')
            ->withPivot('is_mandatory', 'vscode_extension_id', 'usage_note');
    }

    public function notes()
    {
        return $this->hasMany(Note::class);
    }
}
