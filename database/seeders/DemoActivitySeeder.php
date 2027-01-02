<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\QuizAttempt;
use App\Models\SignLesson;
use App\Models\Training;
use App\Models\TrainingProgress;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class DemoActivitySeeder extends Seeder
{
    /**
     * Seed learning progress and sign-language quiz attempts for demo accounts.
     */
    public function run(): void
    {
        /** @var array{training_progress: list<array{user: string, training_slug: string, completed_steps: list<int>, days_ago: int}>, quiz_attempts: list<array{user: string, lesson_title: string, wrong_count: int, days_ago: int}>} $activity */
        $activity = require database_path('seeders/data/demo_activity.php');
        $userIds = User::query()->pluck('id', 'email')->all();

        $this->seedTrainingProgress($activity['training_progress'], $userIds);
        $this->seedQuizAttempts($activity['quiz_attempts'], $userIds);
    }

    /**
     * @param  list<array{user: string, training_slug: string, completed_steps: list<int>, days_ago: int}>  $rows
     * @param  array<string, int>  $userIds
     */
    private function seedTrainingProgress(array $rows, array $userIds): void
    {
        $trainings = Training::query()->get()->keyBy('slug');

        foreach ($rows as $row) {
            $training = $trainings->get($row['training_slug']);
            if ($training === null) {
                continue;
            }

            $isComplete = count($row['completed_steps']) >= count($training->steps);
            $timestamp = Carbon::now()->subDays($row['days_ago']);

            TrainingProgress::query()->updateOrCreate(
                ['user_id' => $userIds[$row['user']], 'training_id' => $training->id],
                [
                    'completed_steps' => $row['completed_steps'],
                    'completed_at' => $isComplete ? $timestamp : null,
                ],
            );
        }
    }

    /**
     * @param  list<array{user: string, lesson_title: string, wrong_count: int, days_ago: int}>  $rows
     * @param  array<string, int>  $userIds
     */
    private function seedQuizAttempts(array $rows, array $userIds): void
    {
        $lessons = SignLesson::query()->with('questions')->get()->keyBy('title');

        foreach ($rows as $row) {
            $lesson = $lessons->get($row['lesson_title']);
            if ($lesson === null || $lesson->questions->isEmpty()) {
                continue;
            }

            $answers = $this->answersWithWrongCount($lesson, $row['wrong_count']);
            $total = count($answers);

            $attempt = QuizAttempt::query()->updateOrCreate(
                ['user_id' => $userIds[$row['user']], 'sign_lesson_id' => $lesson->id],
                [
                    'score' => max(0, $total - $row['wrong_count']),
                    'total' => $total,
                    'answers' => $answers,
                ],
            );
            $attempt->setAttribute('created_at', Carbon::now()->subDays($row['days_ago']));
            $attempt->save();
        }
    }

    /**
     * @return list<int>
     */
    private function answersWithWrongCount(SignLesson $lesson, int $wrongCount): array
    {
        $questions = $lesson->questions->values();
        $total = $questions->count();
        $answers = [];

        foreach ($questions as $index => $question) {
            $markWrong = $index >= ($total - $wrongCount);
            $answers[] = $markWrong ? ($question->correct_index + 1) % 4 : $question->correct_index;
        }

        return $answers;
    }
}
