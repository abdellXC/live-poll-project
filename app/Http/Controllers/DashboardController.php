<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $recentGames = $user->gameSessions()
            ->with('category')
            ->whereNotNull('completed_at')
            ->orderByDesc('completed_at')
            ->limit(10)
            ->get();

        $stats = [
            'total_games' => $user->gamesPlayed(),
            'total_score' => $user->totalScore(),
            'best_score' => $user->bestScore(),
            'avg_score' => $user->gameSessions()->whereNotNull('completed_at')->avg('score') ?? 0,
        ];

        // Category performance
        $categoryStats = $user->gameSessions()
            ->with('category')
            ->whereNotNull('completed_at')
            ->selectRaw('category_id, COUNT(*) as games, SUM(score) as total, AVG(score) as average')
            ->groupBy('category_id')
            ->get();

        return view('dashboard', compact('recentGames', 'stats', 'categoryStats'));
    }
}
