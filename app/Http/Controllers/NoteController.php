<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\View\View;

class NoteController extends Controller
{
    /**
     * List published notes, newest first.
     */
    public function index(): View
    {
        return view('notes', [
            'notes' => Note::query()->published()->get(),
        ]);
    }

    /**
     * Show one published note. Drafts are not found.
     */
    public function show(Note $note): View
    {
        abort_unless($note->is_published, 404);

        return view('notes.show', ['note' => $note]);
    }
}
