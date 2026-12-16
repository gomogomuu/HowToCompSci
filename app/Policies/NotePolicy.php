<?php

namespace App\Policies;

use App\Models\Note;
use App\Models\User;

class NotePolicy
{
    public function upvote(User $user, Note $note): bool
    {
        return $user->id !== $note->user_id;
    }

    public function verify(User $user, Note $note): bool
    {
        return in_array($user->role, ['aslab', 'admin']);
    }

    public function delete(User $user, Note $note): bool
    {
        return $user->id === $note->user_id || $user->role === 'admin';
    }
}