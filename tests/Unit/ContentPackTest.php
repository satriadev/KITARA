<?php

declare(strict_types=1);

/*
 * Integritas paket konten C-02/C-03 (database/seeders/data/*.php).
 * Tes ini hanya memvalidasi struktur data; seeder materi dikerjakan
 * pada B-01 dan seeder komunitas & acara pada B-15.
 */

use App\Enums\EventNeedType;

function signLessons(): array
{
    return require __DIR__.'/../../database/seeders/data/sign_lessons.php';
}

function communityDemo(): array
{
    return require __DIR__.'/../../database/seeders/data/community_demo.php';
}

it('has seven sign lessons across levels 1 to 3 with transcripts', function () {
    $lessons = signLessons();

    expect(array_column($lessons, 'level'))->toBe([1, 1, 1, 2, 2, 3, 3]);

    foreach ($lessons as $lesson) {
        expect($lesson['title'])->not->toBeEmpty()
            ->and($lesson['description'])->not->toBeEmpty()
            ->and($lesson['transcript'])->not->toBeEmpty()
            ->and($lesson)->toHaveKey('video_url')
            ->and($lesson)->toHaveKey('image_path')
            ->and($lesson)->toHaveKey('image_alt');
    }
});

it('has situation visuals for lessons 1, 6, and 7 with existing files and alt text', function () {
    $lessons = signLessons();

    foreach ([0, 5, 6] as $index) {
        expect($lessons[$index]['image_path'])->not->toBeEmpty()
            ->and($lessons[$index]['image_alt'])->not->toBeEmpty()
            ->and(file_exists(__DIR__.'/../../public/'.$lessons[$index]['image_path']))->toBeTrue();
    }

    foreach ([1, 2, 3, 4] as $index) {
        expect($lessons[$index]['image_path'])->toBeNull()
            ->and($lessons[$index]['image_alt'])->toBeNull();
    }
});

it('has thirty-one valid quiz questions with balanced answers', function () {
    $distribution = [0, 0, 0, 0];
    $total = 0;

    foreach (signLessons() as $lesson) {
        foreach ($lesson['questions'] as $question) {
            $total++;
            $distribution[$question['correct_index']]++;
            expect($question['options'])->toHaveCount(4)
                ->and(array_unique($question['options']))->toHaveCount(4)
                ->and($question['correct_index'])->toBeIn([0, 1, 2, 3])
                ->and($question['explanation'])->not->toBeEmpty();
        }
    }

    expect($total)->toBe(31)
        ->and($distribution)->toBe([9, 8, 7, 7]);
});

it('has community demo posts, events, and reports pointing at real targets', function () {
    $demo = communityDemo();
    $comments = 0;

    foreach ($demo['posts'] as $post) {
        $comments += count($post['comments']);
    }

    expect($demo['posts'])->toHaveCount(12)
        ->and($comments)->toBe(18)
        ->and(array_column($demo['events'], 'status'))
        ->toBe(['approved', 'approved', 'pending', 'pending', 'revision_requested', 'rejected', 'finished'])
        ->and($demo['events'][0]['participants'])->toHaveCount(5)
        ->and($demo['reports'])->toHaveCount(5);
});

it('keeps demo event contacts fictional and report targets valid', function () {
    $demo = communityDemo();

    foreach ($demo['events'] as $event) {
        expect($event['whatsapp_number'])->toMatch('/^62812\d{8}$/')
            ->and($event['evidence_type'])->toBe('social_link')
            ->and($event['evidence_url'])->toStartWith('https://example.org/')
            ->and($event['needs']['types'])->each->toBeIn(array_column(EventNeedType::cases(), 'value'));
    }

    foreach ($demo['reports'] as $report) {
        expect($report['status'])->toBeIn(['open', 'actioned', 'dismissed'])
            ->and($report['target']['post_index'])
            ->toBeLessThan(count($demo['posts']));
    }
});
