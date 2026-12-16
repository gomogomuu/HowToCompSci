<?php

namespace App\Http\Controllers;

use App\Models\Perk;

class PerkController extends Controller
{
    public function index()
    {
        $perks = Perk::all();
        $claimedIds = auth()->check()
            ? auth()->user()->perks()->pluck('perks.id')->toArray()
            : [];

        return view('perks.index', compact('perks', 'claimedIds'));
    }

    public function toggleClaim(Perk $perk)
    {
        auth()->user()->perks()->toggle($perk->id);
        return back()->with('success', "Status klaim {$perk->title} diperbarui.");
    }
}