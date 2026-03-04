<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\Routine;
use App\Models\TaskLog;
use App\Services\GamificationService;

class TaskLogController extends Controller
{
    public function logDaily(Request $request, Routine $routine)
    {
        $request->validate([
            'date' => 'required|date',
            'tasks' => 'array'
        ]);

        $user = auth()->user();
        if ($routine->user_id !== $user->id)
            abort(403);

        $submittedTaskIds = $request->input('tasks', []);
        $routineTaskIds = $routine->tasks->pluck('id')->toArray();
        $totalTasks = count($routineTaskIds);

        $previouslyCompletedCount = TaskLog::whereIn('task_id', $routineTaskIds)
            ->where('date', $request->date)
            ->where('is_completed', true)
            ->where('user_id', $user->id)
            ->count();

        // Update all task logs for this routine and date
        foreach ($routineTaskIds as $taskId) {
            $isCompleted = in_array($taskId, $submittedTaskIds);

            $log = TaskLog::firstOrNew([
                'task_id' => $taskId,
                'user_id' => $user->id,
                'date' => $request->date,
            ]);
            $log->is_completed = $isCompleted;
            $log->save();
        }

        $nowCompletedCount = TaskLog::whereIn('task_id', $routineTaskIds)
            ->where('date', $request->date)
            ->where('is_completed', true)
            ->where('user_id', $user->id)
            ->count();

        // Update Gamification safely 
        $gamification = new GamificationService();
        $gamification->syncDailyXp($user, $previouslyCompletedCount, $nowCompletedCount, $totalTasks);

        return redirect()->back()->with('success', 'Daily progress saved! XP synced.');
    }
}
