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
        $query = Note::with(['author', 'course']);

        if ($request->filled('course_id')) {
            $query->where('course_id', $request->course_id);
        }
        if ($request->filled('exam_period')) {
            $query->where('exam_period', $request->exam_period);
        }

        $notes = $query->orderByDesc('is_verified')
            ->orderByDesc('upvotes_count')
            ->latest()
            ->paginate(10);

        $upvotedNoteIds = auth()->check()
            ? auth()->user()->upvotedNotes()->pluck('notes.id')->toArray()
            : [];

        $courses = Course::orderBy('semester')->get();
        $leaderboard = User::where('reputation_points', '>', 0)
            ->orderByDesc('reputation_points')
            ->take(5)
            ->get();

        return view('notes.index', compact('notes', 'courses', 'upvotedNoteIds', 'leaderboard'));
    }

    public function store(StoreNoteRequest $request)
    {
        Note::create([
            'user_id'      => auth()->id(),
            'course_id'    => $request->course_id,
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