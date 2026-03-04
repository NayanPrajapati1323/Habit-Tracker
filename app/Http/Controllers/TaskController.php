<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Routine;

class TaskController extends Controller
{
    public function store(Request $request, Routine $routine)
    {
        if ($routine->user_id !== auth()->id() || $routine->is_locked) {
            return redirect()->back()->with('error', 'Cannot add tasks to this routine.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:daily,weekly',
        ]);

        $routine->tasks()->create([
            'title' => $request->title,
            'type' => $request->type,
        ]);

        return redirect()->back()->with('success', 'Task added successfully.');
    }
}
