<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\GameSession;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'total_games' => GameSession::whereNotNull('completed_at')->count(),
            'total_categories' => Category::count(),
            'total_questions_answered' => DB::table('answers')->count(),
        ];

        $topPlayers = User::select('users.*')
            ->selectRaw('COALESCE(SUM(game_sessions.score), 0) as total_score')
            ->selectRaw('COUNT(game_sessions.id) as games_count')
            ->leftJoin('game_sessions', function ($join) {
                $join->on('users.id', '=', 'game_sessions.user_id')
                    ->whereNotNull('game_sessions.completed_at');
            })
            ->groupBy('users.id')
            ->orderByDesc('total_score')
            ->limit(5)
            ->get();

        $categories = Category::withCount('questions')->limit(6)->get();

        return view('home', compact('stats', 'topPlayers', 'categories'));
    }
}
