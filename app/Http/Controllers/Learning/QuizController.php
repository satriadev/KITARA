<?php

declare(strict_types=1);

namespace App\Http\Controllers\Learning;

use App\Http\Controllers\Controller;
use App\Http\Requests\Learning\SubmitQuizRequest;
use App\Models\SignLesson;
use App\Services\Learning\QuizService;
use Illuminate\Http\RedirectResponse;

class QuizController extends Controller
{
    public function store(SubmitQuizRequest $request, QuizService $quizzes, SignLesson $signLesson): RedirectResponse
    {
        $user = $request->user();
        abort_if($user === null, 401);

        $attempt = $quizzes->submit($user, $signLesson, $request->answers());

        return redirect()->back()
            ->with('success', "Kuis selesai. Skor Anda {$attempt->score} dari {$attempt->total}.");
    }
}
