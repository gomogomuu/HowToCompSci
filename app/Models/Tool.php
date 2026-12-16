<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tool extends Model
{
    protected $fillable = [
        'name', 'slug', 'category', 'recommended_version',
        'win_install_cmd', 'mac_install_cmd', 'official_url',
        'install_type', 'short_description',
    ];

    public function courses()
    {
        return $this->belongsToMany(Course::class, 'course_tool')
            ->withPivot('is_mandatory', 'vscode_extension_id', 'usage_note');
    }
}