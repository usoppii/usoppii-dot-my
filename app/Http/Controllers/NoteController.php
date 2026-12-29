<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class NoteController extends Controller
{
    /**
     * List published notes, newest first, optionally only one category.
     */
    public function index(Request $request): View
    {
        $notes = Note::query()->published()->get();
        $category = $request->query('category');
        $category = is_string($category) && $category !== '' ? $category : null;

        return view('notes', [
            'categories' => $notes->pluck('category')->filter()->unique()->sort(SORT_NATURAL | SORT_FLAG_CASE)->values(),
            'currentCategory' => $category,
            'notes' => $category === null ? $notes : $notes->filter(fn (Note $note): bool => Str::slug($note->category ?? '') === $category),
        ]);
    }

    /**
     * Show one published note, with links to the newer and older notes. Drafts are found only by the signed-in owner, without neighbours.
     */
    public function show(Request $request, Note $note): View
    {
        abort_unless($note->is_published || $request->user() !== null, 404);

        $notes = Note::query()->published()->get(['id', 'slug', 'title']);
        $position = $notes->search(fn (Note $listed): bool => $listed->is($note));

        return view('notes.show', [
            'note' => $note,
            'newer' => $position === false ? null : $notes->get($position - 1),
            'older' => $position === false ? null : $notes->get($position + 1),
        ]);
    }
}
