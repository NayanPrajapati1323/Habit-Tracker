<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class LeaderboardController extends Controller
{
    public function index()
    {
        // Get top 50 users based on XP points
        $topUsers = User::orderBy('xp_points', 'desc')
            ->orderBy('level', 'desc')
            ->take(50)
            ->get();

        return view('leaderboard.index', compact('topUsers'));
    }
}
