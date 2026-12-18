<?php

declare(strict_types=1);

namespace App\Http\Controllers\Training;

use App\Http\Controllers\Controller;
use App\Http\Requests\Training\MarkTrainingStepRequest;
use App\Models\Training;
use App\Services\Training\TrainingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TrainingController extends Controller
{
    public function index(Request $request, TrainingService $trainings): View
    {
        $user = $request->user();
        abort_if($user === null, 401);

        return view('trainings.index')
            ->with('trainings', $trainings->list($user));
    }

    public function show(Request $request, TrainingService $trainings, Training $training): View
    {
        $user = $request->user();
        abort_if($user === null, 401);

        $progress = $trainings->progressFor($user, $training);

        return view('trainings.show')
            ->with('training', $training)
            ->with('completedSteps', $progress->completed_steps ?? [])
            ->with('isCompleted', $progress?->completed_at !== null);
    }

    public function storeStep(
        MarkTrainingStepRequest $request,
        TrainingService $trainings,
        Training $training,
    ): RedirectResponse {
        $user = $request->user();
        abort_if($user === null, 401);

        $progress = $trainings->markStepDone($user, $training, $request->integer('step'));

        $message = $progress->completed_at !== null
            ? 'Semua langkah selesai. Modul ini sudah Anda selesaikan.'
            : 'Langkah ditandai selesai.';

        return redirect()->route('trainings.show', $training)->with('success', $message);
    }
}
