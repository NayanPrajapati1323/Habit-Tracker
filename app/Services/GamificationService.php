<?php

namespace App\Services;

use App\Models\User;
use App\Models\TaskLog;

class GamificationService
{
    /**
     * Check streak and award XP when a task is completed.
     */
    public function handleTaskCompletion(User $user, $date)
    {
        // For simplicity: Add 10 XP per task completed.
        $user->increment('xp_points', 10);

        $this->updateLevel($user);

        // Streak logic: check if this completes the daily routine
        $activeRoutine = $user->routines()->where('is_active', true)->first();
        if ($activeRoutine) {
            $totalTasks = $activeRoutine->tasks()->count();
            $completedTasks = TaskLog::whereIn('task_id', $activeRoutine->tasks->pluck('id'))
                ->where('date', $date)
                ->where('is_completed', true)
                ->where('user_id', $user->id)
                ->count();

            if ($totalTasks > 0 && $completedTasks === $totalTasks) {
                // Award completion bonus
                $user->increment('xp_points', 50);
                $this->updateLevel($user);

                // Set flash to trigger confetti
                session()->flash('trigger_confetti', true);
            }
        }
    }

    /**
     * Calculate and sync daily XP, preventing farming
     */
    public function syncDailyXp(User $user, $prevCount, $nowCount, $totalTasks)
    {
        if ($totalTasks == 0)
            return;

        // Exactly 100 XP available for a complete routine, regardless of task count 
        $xpPerTask = floor(100 / $totalTasks);

        $prevXp = $prevCount * $xpPerTask;
        if ($prevCount == $totalTasks)
            $prevXp = 100;

        $newXp = $nowCount * $xpPerTask;
        if ($nowCount == $totalTasks)
            $newXp = 100;

        $diff = $newXp - $prevXp;

        if ($diff > 0) {
            $user->increment('xp_points', $diff);
        } elseif ($diff < 0) {
            $user->xp_points = max(0, $user->xp_points - abs($diff));
            $user->save();
        }

        // Handle daily completion bonus
        if ($nowCount === $totalTasks && $prevCount < $totalTasks) {
            session()->flash('trigger_confetti', true);
        }

        $this->updateLevel($user);
    }

    /**
     * Nightly streak check (to be run via cron)
     */
    public function checkNightlyStreaks()
    {
        $users = User::all();
        $yesterday = today()->subDay()->format('Y-m-d');

        foreach ($users as $user) {
            $activeRoutine = $user->routines()->where('is_active', true)->first();
            if (!$activeRoutine)
                continue;

            $totalTasks = $activeRoutine->tasks()->count();
            if ($totalTasks === 0)
                continue;

            $completedTasks = TaskLog::whereIn('task_id', $activeRoutine->tasks->pluck('id'))
                ->where('date', $yesterday)
                ->where('is_completed', true)
                ->where('user_id', $user->id)
                ->count();

            if ($completedTasks === $totalTasks) {
                // Streak continues!
                $user->increment('current_streak');

                if ($user->current_streak > $user->longest_streak) {
                    $user->longest_streak = $user->current_streak;
                    $user->save();
                }
            } else {
                // Streak broken. Check freeze passes.
                if ($user->freeze_passes_count > 0 && $user->current_streak > 0) {
                    $user->decrement('freeze_passes_count');
                    // Streak is frozen (maintained)
                } else {
                    $user->current_streak = 0;
                    $user->save();
                }
            }
        }
    }

    /**
     * Calculate and update level based on XP.
     */
    private function updateLevel(User $user)
    {
        // Simple scaling: Level = floor(xp / 100) + 1
        $newLevel = floor($user->xp_points / 200) + 1;

        if ($newLevel > $user->level) {
            $user->level = $newLevel;
            $user->save();

            // Optionally set flash for level up notification
            session()->flash('level_up', $newLevel);
        }
    }
}
