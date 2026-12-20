<?php

declare(strict_types=1);

namespace App\Http\Controllers\Learning;

use App\Http\Controllers\Controller;
use App\Http\Requests\Learning\SubmitQuizRequest;
use App\Models\SignLesson;
use App\Services\Learning\QuizService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QuizController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        abort_if($user === null, 401);

        $lessons = SignLesson::query()
            ->withCount('questions')
            ->orderBy('level')
            ->orderBy('title')
            ->get();

        return view('learning.index', compact('lessons'));
    }

    public function show(Request $request, SignLesson $signLesson): View
    {
        $user = $request->user();
        abort_if($user === null, 401);

        $signLesson->load(['questions' => fn ($query) => $query->orderBy('id')]);
        $attempts = $signLesson->attempts()
            ->where('user_id', $user->id)
            ->latest()
            ->limit(10)
            ->get();

        return view('learning.show', [
            'lesson' => $signLesson,
            'attempts' => $attempts,
        ]);
    }

    public function store(SubmitQuizRequest $request, QuizService $quizzes, SignLesson $signLesson): RedirectResponse
    {
        $user = $request->user();
        abort_if($user === null, 401);

        $attempt = $quizzes->submit($user, $signLesson, $request->answers());

        return redirect()->route('sign-lessons.show', $signLesson)
            ->with('success', "Kuis selesai. Skor Anda {$attempt->score} dari {$attempt->total}.");
    }
}
