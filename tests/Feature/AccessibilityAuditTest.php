<?php

declare(strict_types=1);

use App\Models\Comment;
use App\Models\ContentReport;
use App\Models\Event;
use App\Models\Job;
use App\Models\Post;
use App\Models\QuizQuestion;
use App\Models\SignLesson;
use App\Models\Training;
use App\Models\User;
use Illuminate\Testing\TestResponse;

function expectOneHeadingAndLandmarks(TestResponse $response): void
{
    $html = (string) $response->getContent();

    expect(substr_count($html, '<h1'))->toBe(1)
        ->and($html)->toContain('lang="id"')
        ->and($html)->toContain('href="#main-content"')
        ->and($html)->toContain('Lewati ke konten utama');
}

it('keeps one h1, Indonesian lang, and a skip link on key pages', function () {
    $applicant = User::factory()->applicant()->create();
    $employer = User::factory()->employer()->create();
    $job = Job::factory()->approved()->create(['employer_id' => $employer->id]);
    $training = Training::factory()->create();

    expectOneHeadingAndLandmarks($this->get('/'));
    expectOneHeadingAndLandmarks($this->get(route('login')));

    $this->actingAs($applicant);
    expectOneHeadingAndLandmarks($this->get(route('jobs.index')));
    expectOneHeadingAndLandmarks($this->get(route('jobs.show', $job)));
    expectOneHeadingAndLandmarks($this->get(route('trainings.index')));
    expectOneHeadingAndLandmarks($this->get(route('trainings.show', $training)));
});

it('renders Indonesian dates on the job detail', function () {
    $applicant = User::factory()->applicant()->create();
    $employer = User::factory()->employer()->create();
    $job = Job::factory()->approved()->create([
        'employer_id' => $employer->id,
        'deadline_at' => '2027-12-25',
    ]);

    $this->actingAs($applicant)
        ->get(route('jobs.show', $job))
        ->assertOk()
        ->assertSee('25 Des 2027');
});

it('labels the login and interview practice fields', function () {
    $applicant = User::factory()->applicant()->create();
    $practice = Training::factory()->create(['slug' => 'penyusunan-jawaban-wawancara']);

    $this->get(route('login'))
        ->assertOk()
        ->assertSee('<label for="email"', false)
        ->assertSee('<label for="password"', false);

    $this->actingAs($applicant)
        ->get(route('trainings.show', $practice))
        ->assertOk()
        ->assertSee('<label for="interview-question"', false)
        ->assertSee('<label for="interview-answer"', false);

    $this->actingAs($applicant)
        ->get(route('trainings.index'))
        ->assertOk()
        ->assertSee('aria-label="Progres modul', false);
});

it('exposes landmarks and labelled controls for screen readers', function () {
    $employer = User::factory()->employer()->create();

    $this->get('/')
        ->assertOk()
        ->assertSee('<header', false)
        ->assertSee('<main', false)
        ->assertSee('<footer', false)
        ->assertSee('aria-label="Utama"', false)
        ->assertSee('aria-label="Navigasi seluler"', false)
        ->assertSee('aria-controls="mobile-nav"', false)
        ->assertSee('Ukuran teks')
        ->assertSee('Kontras');

    $this->actingAs($employer)
        ->get(route('employer.jobs.create'))
        ->assertOk()
        ->assertSee('<label for="title"', false)
        ->assertSee('<label for="description"', false)
        ->assertSee('<label for="location"', false)
        ->assertSee('<label for="work_type"', false);
});

it('keeps sign lesson pages navigable with labelled quiz groups', function () {
    $applicant = User::factory()->applicant()->create();
    $lesson = SignLesson::factory()->create(['title' => 'Salam Sehari-hari']);
    QuizQuestion::factory()->create([
        'sign_lesson_id' => $lesson->id,
        'question' => 'Apa arti salam ini?',
        'options' => ['Halo', 'Terima kasih', 'Sampai jumpa', 'Maaf'],
        'correct_index' => 0,
    ]);

    $this->actingAs($applicant);
    $index = $this->get(route('sign-lessons.index'));
    expectOneHeadingAndLandmarks($index);
    $index->assertSee('aria-label="Buka materi: Salam Sehari-hari"', false);

    $show = $this->get(route('sign-lessons.show', $lesson));
    expectOneHeadingAndLandmarks($show);
    $show->assertSee('<fieldset', false)
        ->assertSee('<legend', false)
        ->assertSee('Video belum tersedia')
        ->assertSee('Transkrip teks');
});

it('labels community actions so repeated controls stay distinguishable', function () {
    $applicant = User::factory()->applicant()->create();
    $other = User::factory()->general()->create();
    $post = Post::factory()->create(['user_id' => $applicant, 'body' => 'Halo Komunitas']);
    Comment::factory()->create(['post_id' => $post->id, 'user_id' => $applicant]);
    $otherPost = Post::factory()->create(['user_id' => $other, 'body' => 'Halo juga']);
    Comment::factory()->create(['post_id' => $otherPost->id, 'user_id' => $other]);

    $this->actingAs($applicant);
    $response = $this->get(route('community.index'));
    expectOneHeadingAndLandmarks($response);
    $response->assertOk()
        ->assertSee('<label for="new-post-body"', false)
        ->assertSee('<label for="comment-body-'.$post->id.'"', false)
        ->assertSee('<label for="reason-post-'.$otherPost->id.'"', false)
        ->assertSee('aria-label="Hapus postingan oleh '.$applicant->name.'"', false)
        ->assertSee('aria-label="Laporkan postingan oleh '.$other->name.'"', false)
        ->assertSee('aria-label="Laporkan komentar oleh '.$other->name.'"', false);
});

it('announces new-tab contact links and labels event detail links', function () {
    $applicant = User::factory()->applicant()->create();
    $general = User::factory()->general()->create();
    $event = Event::factory()->approved()->create([
        'organizer_id' => $general->id,
        'title' => 'Kelas Isyarat Dasar',
        'contact_consent' => true,
    ]);

    $this->actingAs($applicant);
    $index = $this->get(route('events.index'));
    expectOneHeadingAndLandmarks($index);
    $index->assertSee('aria-label="Lihat detail acara: Kelas Isyarat Dasar"', false);

    $this->get(route('events.show', $event))
        ->assertOk()
        ->assertSee('membuka tab baru');
});

it('keeps admin queues labelled and offers the accessibility panel', function () {
    $admin = User::factory()->admin()->create();
    $event = Event::factory()->create(['title' => 'Acara Menunggu']);
    ContentReport::factory()->create();

    $this->actingAs($admin);
    $events = $this->get(route('admin.events.pending'));
    expectOneHeadingAndLandmarks($events);
    $events->assertSee('Ukuran teks')
        ->assertSee('<label for="approve-note-'.$event->id.'"', false)
        ->assertSee('aria-label="Setujui acara: Acara Menunggu"', false);

    $reports = $this->get(route('admin.reports.open'));
    expectOneHeadingAndLandmarks($reports);
    $reports->assertSee('aria-label="Tindak lanjuti laporan konten:', false)
        ->assertSee('aria-label="Abaikan laporan konten:', false);
});

it('keeps a visible focus style and smooth scrolling in the stylesheet', function () {
    $css = (string) file_get_contents(resource_path('css/app.css'));

    expect($css)->toContain(':focus-visible')
        ->and($css)->toContain('outline: 3px solid')
        ->and($css)->toContain('scroll-behavior: smooth');
});
