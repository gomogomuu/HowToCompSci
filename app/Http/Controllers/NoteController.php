<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreNoteRequest;
use App\Models\Course;
use App\Models\Note;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class NoteController extends Controller
{
    public function index(Request $request)
    {
        $courses = Course::orderBy('semester')->orderBy('code')->get();
        $semesters = $courses->pluck('semester')
            ->merge(Note::whereNotNull('semester')->pluck('semester'))
            ->map(fn ($semester) => (int) $semester)
            ->unique()
            ->sort()
            ->values()
            ->all();

        $query = Note::with(['author', 'course']);

        $semester = $request->filled('semester') && in_array((int) $request->semester, $semesters, true)
            ? (int) $request->semester
            : null;

        if ($semester !== null) {
            $query->where('semester', $semester);
        }

        if ($request->filled('course_id')) {
            $courseId = (int) $request->course_id;
            $courseSemester = $courses->firstWhere('id', $courseId)?->semester;

            $query->where(function ($q) use ($courseId, $courseSemester) {
                $q->where('course_id', $courseId);

                // Semester-wide pinned notes (e.g. HIMTI Responsi) belong to every course in that semester.
                if ($courseSemester !== null) {
                    $q->orWhere(function ($q2) use ($courseSemester) {
                        $q2->whereNull('course_id')->where('semester', $courseSemester);
                    });
                }
            });
        }

        if ($request->filled('exam_period')) {
            $query->where('exam_period', $request->exam_period);
        }

        $notes = $query->orderByDesc('is_pinned')
            ->orderByDesc('is_verified')
            ->orderByDesc('upvotes_count')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $filterCourses = $semester !== null
            ? $courses->where('semester', $semester)->values()
            : $courses;

        $upvotedNoteIds = auth()->check()
            ? auth()->user()->upvotedNotes()->pluck('notes.id')->toArray()
            : [];

        $leaderboard = User::topContributors()->take(5)->get();

        return view('notes.index', compact(
            'notes', 'courses', 'filterCourses', 'semesters', 'semester', 'upvotedNoteIds', 'leaderboard'
        ));
    }

    public function store(StoreNoteRequest $request)
    {
        $course = Course::findOrFail($request->course_id);

        Note::create([
            'user_id'      => auth()->id(),
            'course_id'    => $course->id,
            'semester'     => $course->semester,
            'title'        => $request->title,
            'exam_period'  => $request->exam_period,
            'platform'     => $request->platform,
            'external_url' => $request->external_url,
            'description'  => $request->description,
        ]);

        return back()->with('success', 'Catatan berhasil dibagikan ke forum!');
    }

    public function upvote(Note $note)
    {
        Gate::authorize('upvote', $note);

        $user = auth()->user();
        $alreadyUpvoted = $user->upvotedNotes()->where('note_id', $note->id)->exists();

        DB::transaction(function () use ($user, $note, $alreadyUpvoted) {
            if ($alreadyUpvoted) {
                $user->upvotedNotes()->detach($note->id);
                $note->decrement('upvotes_count');
                $note->author()->decrement('reputation_points', 10);
            } else {
                $user->upvotedNotes()->attach($note->id);
                $note->increment('upvotes_count');
                $note->author()->increment('reputation_points', 10);
            }
        });

        return back();
    }

    public function verify(Note $note)
    {
        Gate::authorize('verify', $note);

        if (! $note->is_verified) {
            DB::transaction(function () use ($note) {
                $note->update([
                    'is_verified' => true,
                    'verified_by' => auth()->id(),
                ]);
                $note->author()->increment('reputation_points', 50);
            });
        }

        return back()->with('success', 'Catatan diverifikasi & +50 poin reputasi diberikan ke kontributor.');
    }

    public function destroy(Note $note)
    {
        Gate::authorize('delete', $note);
        $note->delete();

        return back()->with('success', 'Catatan dihapus.');
    }
}