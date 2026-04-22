<?php

namespace App\Http\Controllers;

use App\Events\LeaderboardUpdated;
use App\Models\Answer;
use App\Models\Category;
use App\Models\GameSession;
use App\Models\Question;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class QuizController extends Controller
{
    /**
     * Start a new quiz session for the given category.
     */
    public function start(Category $category)
    {
        $questionsCount = $category->questions()->count();

        if ($questionsCount === 0) {
            return redirect()->route('categories.index')
                ->with('error', 'Aucune question disponible pour cette catégorie.');
        }

        // Get 10 random question IDs
        $questionIds = $category->questions()
            ->inRandomOrder()
            ->limit(10)
            ->pluck('id')
            ->toArray();

        // Create game session
        $session = GameSession::create([
            'user_id' => Auth::id(),
            'category_id' => $category->id,
            'score' => 0,
            'total_questions' => count($questionIds),
            'current_question' => 0,
        ]);

        // Store question order in cache/session
        session()->put("quiz_{$session->id}_questions", $questionIds);

        return redirect()->route('quiz.show', ['session' => $session->id, 'n' => 1]);
    }

    /**
     * Show question N of the quiz.
     */
    public function show(GameSession $session, int $n)
    {
        // Security: verify the session belongs to the current user
        if ($session->user_id !== Auth::id()) {
            abort(403);
        }

        // Check if quiz is already completed
        if ($session->isCompleted()) {
            return redirect()->route('quiz.results', $session);
        }

        $questionIds = session()->get("quiz_{$session->id}_questions", []);

        if (empty($questionIds) || $n < 1 || $n > count($questionIds)) {
            return redirect()->route('quiz.results', $session);
        }

        // Check if this question was already answered
        $currentQuestionId = $questionIds[$n - 1];
        $alreadyAnswered = $session->answers()->where('question_id', $currentQuestionId)->exists();

        if ($alreadyAnswered && $n < count($questionIds)) {
            return redirect()->route('quiz.show', ['session' => $session->id, 'n' => $n + 1]);
        } elseif ($alreadyAnswered) {
            return redirect()->route('quiz.results', $session);
        }

        $question = Question::findOrFail($currentQuestionId);
        $category = $session->category;

        return view('quiz.show', [
            'session' => $session,
            'question' => $question,
            'questionNumber' => $n,
            'totalQuestions' => count($questionIds),
            'category' => $category,
        ]);
    }

    /**
     * Submit an answer for the current question.
     */
    public function answer(Request $request, GameSession $session)
    {
        if ($session->user_id !== Auth::id()) {
            abort(403);
        }

        if ($session->isCompleted()) {
            return redirect()->route('quiz.results', $session);
        }

        $request->validate([
            'question_id' => 'required|exists:questions,id',
            'selected_answer' => 'required|integer|min:0|max:3',
            'question_number' => 'required|integer|min:1',
        ]);

        $question = Question::findOrFail($request->question_id);
        $isCorrect = (int) $request->selected_answer === $question->correct_answer;

        // Save the answer
        Answer::create([
            'game_session_id' => $session->id,
            'question_id' => $question->id,
            'selected_answer' => $request->selected_answer,
            'is_correct' => $isCorrect,
        ]);

        // Update score
        if ($isCorrect) {
            $session->increment('score');
        }
        $session->update(['current_question' => $request->question_number]);

        $questionIds = session()->get("quiz_{$session->id}_questions", []);
        $nextQuestion = $request->question_number + 1;

        // If last question, complete the session
        if ($nextQuestion > count($questionIds)) {
            $session->update(['completed_at' => now()]);

            // Broadcast leaderboard update
            $this->broadcastLeaderboard();

            return redirect()->route('quiz.results', $session);
        }

        // Show feedback briefly, then redirect to next question
        return view('quiz.feedback', [
            'session' => $session,
            'question' => $question,
            'selectedAnswer' => (int) $request->selected_answer,
            'isCorrect' => $isCorrect,
            'nextQuestion' => $nextQuestion,
            'totalQuestions' => count($questionIds),
            'category' => $session->category,
            'questionNumber' => $request->question_number,
        ]);
    }

    /**
     * Show quiz results.
     */
    public function results(GameSession $session)
    {
        if ($session->user_id !== Auth::id()) {
            abort(403);
        }

        $session->load(['answers.question', 'category', 'user']);

        return view('quiz.results', [
            'session' => $session,
        ]);
    }

    /**
     * Broadcast the updated leaderboard.
     */
    private function broadcastLeaderboard(): void
    {
        try {
            $leaderboard = User::select('users.id', 'users.name')
                ->selectRaw('COALESCE(SUM(game_sessions.score), 0) as total_score')
                ->selectRaw('COUNT(game_sessions.id) as games_count')
                ->join('game_sessions', function ($join) {
                    $join->on('users.id', '=', 'game_sessions.user_id')
                        ->whereNotNull('game_sessions.completed_at');
                })
                ->groupBy('users.id', 'users.name')
                ->orderByDesc('total_score')
                ->limit(20)
                ->get()
                ->toArray();

            event(new LeaderboardUpdated($leaderboard));
        } catch (\Exception $e) {
            // Silently fail if broadcasting is unavailable
            \Log::warning('Failed to broadcast leaderboard: ' . $e->getMessage());
        }
    }
}
