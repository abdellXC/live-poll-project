<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\DB;

class LeaderboardController extends Controller
{
    public function index()
    {
        $leaderboard = User::select('users.id', 'users.name', 'users.created_at')
            ->selectRaw('COALESCE(SUM(game_sessions.score), 0) as total_score')
            ->selectRaw('COUNT(game_sessions.id) as games_count')
            ->selectRaw('COALESCE(MAX(game_sessions.score), 0) as best_score')
            ->join('game_sessions', function ($join) {
                $join->on('users.id', '=', 'game_sessions.user_id')
                    ->whereNotNull('game_sessions.completed_at');
            })
            ->groupBy('users.id', 'users.name', 'users.created_at')
            ->orderByDesc('total_score')
            ->limit(50)
            ->get();

        return view('leaderboard', compact('leaderboard'));
    }
}
