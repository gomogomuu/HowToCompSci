<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'github_id', 'avatar_url', 'role', 'reputation_points',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    protected function tierBadge(): Attribute
    {
        return Attribute::get(function () {
            return match (true) {
                $this->reputation_points >= 500 => 'Suhu Matkul',
                $this->reputation_points >= 200 => 'Lab Savior',
                $this->reputation_points >= 50  => 'Note Contributor',
                default                         => 'Freshman',
            };
        });
    }

    public function tools()
    {
        return $this->belongsToMany(Tool::class, 'user_tools')
            ->withPivot('status', 'installed_at')
            ->withTimestamps();
    }

    public function perks()
    {
        return $this->belongsToMany(Perk::class, 'user_perks')
            ->withPivot('claimed_at');
    }

    public function notes()
    {
        return $this->hasMany(Note::class);
    }

    public function upvotedNotes()
    {
        return $this->belongsToMany(Note::class, 'note_upvotes');
    }
}