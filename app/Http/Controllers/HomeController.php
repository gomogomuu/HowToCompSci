<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Guide;
use App\Models\Note;
use App\Models\Perk;
use App\Models\Tool;
use App\Models\User;

class HomeController extends Controller
{
    public function index()
    {
        return view('welcome', [
            'totalTools'      => Tool::count(),
            'totalPerks'      => Perk::count(),
            'totalNotes'      => Note::count(),
            'topContributors' => User::orderByDesc('reputation_points')->take(5)->get(),
            'featuredNotes'   => Note::with(['author', 'course'])->orderByDesc('upvotes_count')->take(3)->get(),
            'curriculumCourses' => Course::with('tools')->orderBy('semester')->orderBy('code')->get(),
            'installedToolIds' => auth()->check()
                ? auth()->user()->tools()->wherePivot('status', 'installed')->pluck('tools.id')->toArray()
                : [],
        ]);
    }

    public function dashboard()
    {
        $user = auth()->user();
        $allTools = Tool::all();
        $installedToolIds = $user->tools()->wherePivot('status', 'installed')->pluck('tools.id')->toArray();

        $progressPercent = $allTools->count() > 0
            ? round((count($installedToolIds) / $allTools->count()) * 100)
            : 0;

        return view('dashboard', [
            'user'             => $user,
            'courses'          => Course::with('tools')->orderBy('semester')->get(),
            'installedToolIds' => $installedToolIds,
            'progressPercent'  => $progressPercent,
            'claimedPerksCount'=> $user->perks()->count(),
            'totalPerksCount'  => Perk::count(),
            'myNotes'          => $user->notes()->with('course')->latest()->get(),
            'guides'           => Guide::orderBy('sort_order')->get(),
        ]);
    }
}
