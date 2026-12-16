<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Perk extends Model
{
    protected $fillable = [
        'title', 'slug', 'provider', 'benefit_summary',
        'claim_steps', 'claim_url', 'requires_binus_email',
    ];

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_perks')->withPivot('claimed_at');
    }
}