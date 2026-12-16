<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Guide;
use App\Models\Note;
use App\Models\Perk;
use App\Models\Tool;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminDashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'usersCount'   => User::count(),
            'courses'      => Course::all(),
            'tools'        => Tool::all(),
            'perks'        => Perk::all(),
            'guides'       => Guide::all(),
            'pendingNotes' => Note::with(['author', 'course'])->where('is_verified', false)->latest()->get(),
        ]);
    }

    public function storeCourse(Request $request)
    {
        $data = $request->validate([
            'code'        => 'required|string|max:20|unique:courses,code',
            'name'        => 'required|string|max:150',
            'semester'    => 'required|integer|in:1,2,3',
            'description' => 'nullable|string',
        ]);
        Course::create($data);
        return back()->with('success', 'Mata kuliah ditambahkan.');
    }

    public function storeTool(Request $request)
    {
        $data = $request->validate([
            'name'                => 'required|string|max:100',
            'category'            => 'required|in:compiler,ide,runtime,database,utility',
            'recommended_version' => 'required|string|max:50',
            'win_install_cmd'     => 'nullable|string|max:255',
            'mac_install_cmd'     => 'nullable|string|max:255',
            'official_url'        => 'required|url',
            'install_type'        => 'required|in:script,manual_link',
            'short_description'   => 'required|string',
            'course_ids'          => 'nullable|array',
            'course_ids.*'        => 'integer|exists:courses,id',
        ]);
        $data['slug'] = Str::slug($data['name']) . '-' . Str::random(4);
        $courseIds = $data['course_ids'] ?? [];
        unset($data['course_ids']);
        $tool = Tool::create($data);

        if (!empty($courseIds)) {
            $tool->courses()->sync($courseIds);
        }
        return back()->with('success', 'Tool berhasil ditambahkan.');
    }

    public function storePerk(Request $request)
    {
        $data = $request->validate([
            'title'           => 'required|string|max:150',
            'provider'        => 'required|string|max:100',
            'benefit_summary' => 'required|string|max:255',
            'claim_steps'     => 'required|string',
            'claim_url'       => 'required|url',
        ]);
        $data['slug'] = Str::slug($data['title']) . '-' . Str::random(4);
        Perk::create($data);
        return back()->with('success', 'Student Perk ditambahkan.');
    }

    public function storeGuide(Request $request)
    {
        $data = $request->validate([
            'title'            => 'required|string|max:200',
            'category'         => 'required|in:github,shortcuts,os_hygiene,debugging,vscode,leetcode',
            'reading_time'     => 'required|string|max:30',
            'summary'          => 'required|string|max:255',
            'content_markdown' => 'required|string',
            'is_optional'      => 'boolean',
        ]);
        $data['slug'] = Str::slug($data['title']) . '-' . Str::random(4);
        Guide::create($data);
        return back()->with('success', 'Pocket Guide ditambahkan.');
    }
}