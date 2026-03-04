<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Routine;
use App\Models\TaskLog;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        // Get user's active routine
        $activeRoutine = $user->routines()->with('tasks')->where('is_active', true)->first();
        $draftRoutine = null;

        if (!$activeRoutine) {
            $draftRoutine = $user->routines()->with('tasks')->where('is_active', false)->where('is_locked', false)->latest()->first();
        }

        $date = today()->toDateString();

        // Load task logs for the date if active routine exists
        $logs = [];
        if ($activeRoutine) {
            $logs = TaskLog::whereIn('task_id', $activeRoutine->tasks->pluck('id'))
                ->where('date', $date)
                ->where('user_id', $user->id)
                ->get()
                ->keyBy('task_id');
        }

        // Generate data for graph (based on target days)
        $graphData = [];
        $graphLabels = [];
        $monthlyGrid = [];
        $daysInMonth = today()->daysInMonth;
        $currentDay = today()->day;

        if ($activeRoutine) {
            $daysToShow = min($activeRoutine->target_days, 30); // Max 30 days for graph
            $start = today()->subDays($daysToShow - 1);
            $end = today();
            $allTasksCount = $activeRoutine->tasks->count();

            $dateRange = new \DatePeriod(
                $start,
                new \DateInterval('P1D'),
                $end->addDay()
            );

            foreach ($dateRange as $dt) {
                $d = $dt->format('Y-m-d');
                $graphLabels[] = $dt->format('M d');

                if ($allTasksCount > 0) {
                    $completedCount = TaskLog::whereIn('task_id', $activeRoutine->tasks->pluck('id'))
                        ->where('date', $d)
                        ->where('is_completed', true)
                        ->where('user_id', $user->id)
                        ->count();
                    $graphData[] = round(($completedCount / $allTasksCount) * 100);
                } else {
                    $graphData[] = 0;
                }
            }

            // Grid logic
            $monthStart = today()->startOfMonth();
            $allLogsThisMonth = TaskLog::whereIn('task_id', $activeRoutine->tasks->pluck('id'))
                ->where('user_id', $user->id)
                ->whereBetween('date', [$monthStart->format('Y-m-d'), today()->endOfMonth()->format('Y-m-d')])
                ->get()
                ->groupBy('task_id');

            foreach ($activeRoutine->tasks as $task) {
                $taskLogs = $allLogsThisMonth->get($task->id, collect())->keyBy('date');
                $gridRow = [];
                for ($i = 1; $i <= $daysInMonth; $i++) {
                    $dateObj = $monthStart->copy()->addDays($i - 1);
                    $dateStr = $dateObj->format('Y-m-d');

                    $isPast = $i < $currentDay;
                    $isToday = $i === $currentDay;

                    $log = $taskLogs->get($dateStr);
                    $isCompleted = $log ? $log->is_completed : false;

                    if ($i > $currentDay) {
                        $status = '';
                    } elseif ($isToday) {
                        $status = $isCompleted ? 'O' : 'pending';
                    } else { // past
                        // If it's before the routine was even created/activated
                        if ($dateObj->startOfDay()->lt($activeRoutine->updated_at->startOfDay())) {
                            $status = '-';
                        } else {
                            $status = $isCompleted ? 'O' : 'X';
                        }
                    }

                    $gridRow[$i] = [
                        'status' => $status,
                        'date' => $dateStr
                    ];
                }
                $monthlyGrid[$task->id] = $gridRow;
            }
        }

        return view('dashboard.index', compact('activeRoutine', 'draftRoutine', 'date', 'logs', 'graphLabels', 'graphData', 'monthlyGrid', 'daysInMonth', 'currentDay'));
    }
}
