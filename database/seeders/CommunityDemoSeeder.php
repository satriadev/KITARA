<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\ContentReport;
use App\Models\Event;
use App\Models\Post;
use App\Models\QuizAttempt;
use App\Models\SignLesson;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;

/**
 * Demo data for community, events, and one quiz attempt.
 *
 * Content lives in data/community_demo.php (task C-03); this seeder only
 * converts it. Extra users, posts, and events require DemoUserSeeder
 * (and SignLessonSeeder for the quiz attempt) to run first.
 */
class CommunityDemoSeeder extends Seeder
{
    public function run(): void
    {
        /** @var array<string, mixed> $data */
        $data = require database_path('seeders/data/community_demo.php');

        $this->createExtraUsers($this->listOf($data['extra_users']));
        $posts = $this->createPosts($this->listOf($data['posts']));
        $this->createEvents($this->listOf($data['events']));
        $this->createReports($this->listOf($data['reports']), $posts);
        $this->seedQuizAttempt();
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function listOf(mixed $value): array
    {
        $items = [];

        foreach ((array) $value as $item) {
            $items[] = (array) $item;
        }

        return $items;
    }

    /** @param list<array<string, mixed>> $users */
    private function createExtraUsers(array $users): void
    {
        foreach ($users as $user) {
            User::query()->updateOrCreate(
                ['email' => (string) $user['email']],
                [
                    'name' => (string) $user['name'],
                    'password' => 'password',
                    'role' => (string) $user['role'],
                    'disability_type' => null,
                    'email_verified_at' => now(),
                ],
            );
        }
    }

    /**
     * @param  list<array<string, mixed>>  $posts
     * @return list<Post>
     */
    private function createPosts(array $posts): array
    {
        $created = [];

        foreach ($posts as $data) {
            $post = Post::query()->updateOrCreate([
                'user_id' => $this->userIdByEmail((string) $data['author']),
                'body' => (string) $data['body'],
            ]);
            $this->backdate($post, (int) $data['posted_days_ago']);
            $this->createComments($post, $this->listOf($data['comments'] ?? []));
            $created[] = $post;
        }

        return $created;
    }

    /** @param list<array<string, mixed>> $comments */
    private function createComments(Post $post, array $comments): void
    {
        foreach ($comments as $data) {
            $comment = Comment::query()->updateOrCreate([
                'post_id' => $post->id,
                'user_id' => $this->userIdByEmail((string) $data['author']),
                'body' => (string) $data['body'],
            ]);
            $this->backdate($comment, (int) $data['commented_days_ago']);
        }
    }

    /** @param list<array<string, mixed>> $events */
    private function createEvents(array $events): void
    {
        foreach ($events as $data) {
            $event = Event::query()->updateOrCreate(
                ['title' => (string) $data['title']],
                $this->eventAttributes($data),
            );
            $this->createReview($event, $data['review'] ?? null);
            $event->participants()->syncWithoutDetaching($this->participantIds($data));
        }
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function eventAttributes(array $data): array
    {
        return [
            'organizer_id' => $this->userIdByEmail((string) $data['organizer']),
            'category' => isset($data['category']) ? (string) $data['category'] : null,
            'description' => (string) $data['description'],
            'starts_at' => now()->addDays((int) $data['starts_in_days'])
                ->setTimeFromTimeString((string) $data['start_time']),
            'location' => (string) $data['location'],
            'latitude' => isset($data['latitude']) ? (float) $data['latitude'] : null,
            'longitude' => isset($data['longitude']) ? (float) $data['longitude'] : null,
            'is_online' => (bool) $data['is_online'],
            'needs' => (array) $data['needs'],
            'fund_plan' => (string) $data['fund_plan'],
            'organizer_name' => (string) $data['organizer_name'],
            'city' => (string) $data['city'],
            'whatsapp_number' => (string) $data['whatsapp_number'],
            'contact_consent' => (bool) $data['contact_consent'],
            'evidence_type' => (string) $data['evidence_type'],
            'evidence_path' => null,
            'evidence_url' => (string) $data['evidence_url'],
            'status' => (string) $data['status'],
        ];
    }

    private function createReview(Event $event, mixed $review): void
    {
        if (! is_array($review)) {
            return;
        }

        $record = $event->reviews()->updateOrCreate(
            [
                'admin_id' => $this->userIdByEmail((string) $review['admin']),
                'decision' => (string) $review['decision'],
            ],
            ['note' => (string) $review['note']],
        );
        $this->backdate($record, (int) $review['reviewed_days_ago']);
    }

    /**
     * @param  array<string, mixed>  $data
     * @return list<int>
     */
    private function participantIds(array $data): array
    {
        $ids = [];

        foreach ((array) ($data['participants'] ?? []) as $email) {
            $ids[] = $this->userIdByEmail((string) $email);
        }

        return $ids;
    }

    /**
     * @param  list<array<string, mixed>>  $reports
     * @param  list<Post>  $posts
     */
    private function createReports(array $reports, array $posts): void
    {
        foreach ($reports as $data) {
            $reportable = $this->reportableOf((array) $data['target'], $posts);
            ContentReport::query()->updateOrCreate(
                [
                    'reporter_id' => $this->userIdByEmail((string) $data['reporter']),
                    'reportable_type' => $reportable->getMorphClass(),
                    'reportable_id' => $reportable->getKey(),
                    'reason' => (string) $data['reason'],
                ],
                ['status' => (string) $data['status']],
            );
        }
    }

    /**
     * @param  array<string, mixed>  $target
     * @param  list<Post>  $posts
     */
    private function reportableOf(array $target, array $posts): Model
    {
        $post = $posts[(int) $target['post_index']];

        if ((string) $target['type'] === 'comment') {
            return $post->comments()->orderBy('id')->skip((int) $target['comment_index'])->firstOrFail();
        }

        return $post;
    }

    private function seedQuizAttempt(): void
    {
        $lesson = SignLesson::query()->with('questions')->orderBy('id')->first();

        if ($lesson === null) {
            return;
        }

        $answers = $this->demoAnswers($lesson);
        $attempt = QuizAttempt::query()->updateOrCreate(
            [
                'user_id' => $this->userIdByEmail('applicant.deaf@kitara.test'),
                'sign_lesson_id' => $lesson->id,
            ],
            [
                'score' => count($answers) - 1,
                'total' => count($answers),
                'answers' => $answers,
            ],
        );
        $this->backdate($attempt, 1);
    }

    /** @return list<int> */
    private function demoAnswers(SignLesson $lesson): array
    {
        $answers = [];
        $questions = $lesson->questions->values();

        foreach ($questions as $index => $question) {
            $isLast = $index === $questions->count() - 1;
            $answers[] = $isLast ? ($question->correct_index + 1) % 4 : $question->correct_index;
        }

        return $answers;
    }

    private function backdate(Model $model, int $daysAgo): void
    {
        $model->setAttribute('created_at', Carbon::now()->subDays($daysAgo));
        $model->save();
    }

    private function userIdByEmail(string $email): int
    {
        return User::query()->where('email', $email)->firstOrFail()->id;
    }
}
