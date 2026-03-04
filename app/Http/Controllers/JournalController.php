<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Journal;

class JournalController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $date = today()->toDateString();

        // Get today's journal if exists
        $journal = $user->journals()->where('date', $date)->first();

        // Get past journals
        $pastJournals = $user->journals()->where('date', '<', $date)->orderBy('date', 'desc')->get();

        return view('journal.index', compact('journal', 'pastJournals', 'date'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'mood_score' => 'required|integer|min:1|max:5',
            'gratitude_text' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $date = today()->toDateString();
        $user = auth()->user();

        $journal = $user->journals()->firstOrNew(['date' => $date]);
        $journal->mood_score = $request->mood_score;
        $journal->gratitude_text = $request->gratitude_text;
        $journal->notes = $request->notes;
        $journal->save();

        return redirect()->back()->with('success', 'Journal saved successfully for today!');
    }
}
