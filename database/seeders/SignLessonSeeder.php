<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\SignLesson;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;

class SignLessonSeeder extends Seeder
{
    public function run(): void
    {
        /** @var list<array<string, mixed>> $lessons */
        $lessons = require database_path('seeders/data/sign_lessons.php');

        foreach ($lessons as $data) {
            $this->seedLesson($data);
        }
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function seedLesson(array $data): void
    {
        /** @var list<array<string, mixed>> $questions */
        $questions = $data['questions'];

        $lesson = SignLesson::query()->updateOrCreate(
            ['title' => $data['title']],
            Arr::except($data, ['questions', 'title']),
        );

        $lesson->questions()->delete();
        $lesson->questions()->createMany($questions);
    }
}
