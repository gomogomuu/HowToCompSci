<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Tool;
use Illuminate\Http\Request;

class CurriculumController extends Controller
{
    public function index(Request $request)
    {
        $semester = $request->query('semester', 'all');
        $query = Course::with('tools')->orderBy('semester')->orderBy('code');
        if (in_array((string) $semester, ['1', '2', '3'], true)) {
            $query->where('semester', (int) $semester);
        } else {
            $semester = 'all';
        }
        $courses = $query->get();

        $installedToolIds = auth()->check()
            ? auth()->user()->tools()->wherePivot('status', 'installed')->pluck('tools.id')->toArray()
            : [];

        return view('curriculum.index', compact('courses', 'semester', 'installedToolIds'));
    }

    public function toggleStatus(Tool $tool)
    {
        $user = auth()->user();
        $existing = $user->tools()->where('tool_id', $tool->id)->first();

        if ($existing && $existing->pivot->status === 'installed') {
            $user->tools()->updateExistingPivot($tool->id, [
                'status'       => 'pending',
                'installed_at' => null,
            ]);
        } else {
            $user->tools()->syncWithoutDetaching([
                $tool->id => [
                    'status'       => 'installed',
                    'installed_at' => now(),
                ],
            ]);
        }

        return back()->with('success', "Status instalasi {$tool->name} diperbarui.");
    }

    public function updateVersion(Request $request, Tool $tool)
    {
        $request->validate(['recommended_version' => 'required|string|max:50']);
        $tool->update(['recommended_version' => $request->recommended_version]);

        return back()->with('success', "Versi rekomendasi {$tool->name} dikunci ke {$tool->recommended_version}.");
    }
}
