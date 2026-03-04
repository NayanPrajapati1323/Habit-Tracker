<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Routine;

class RoutineController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $activeRoutine = $user->routines()->where('is_active', true)->first();
        $draftRoutine = $user->routines()->with('tasks')->where('is_active', false)->where('is_locked', false)->latest()->first();

        return view('routines.index', compact('activeRoutine', 'draftRoutine'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'target_days' => 'required|integer|min:1|max:365',
        ]);

        auth()->user()->routines()->create([
            'name' => $request->name,
            'target_days' => $request->target_days,
            'is_active' => false,
            'is_locked' => false,
        ]);

        return redirect()->back()->with('success', 'Routine created. You can now add tasks to it.');
    }

    public function activate(Routine $routine)
    {
        if ($routine->user_id !== auth()->id()) {
            abort(403);
        }

        if ($routine->tasks()->count() < 5) {
            return redirect()->back()->with('error', 'You must add at least 5 tasks to activate your routine.');
        }

        // Deactivate all others
        auth()->user()->routines()->update(['is_active' => false]);

        // Activate and lock this one
        $routine->update([
            'is_active' => true,
            'is_locked' => true,
        ]);

        return redirect()->back()->with('success', 'Routine activated! Your old tasks are locked.');
    }

    public function destroy(Routine $routine)
    {
        if ($routine->user_id !== auth()->id()) {
            abort(403);
        }

        $routine->delete();

        return redirect()->back()->with('success', 'Routine deleted successfully.');
    }
}
