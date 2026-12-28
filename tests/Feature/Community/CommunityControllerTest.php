<?php

declare(strict_types=1);

use App\Enums\Role;
use App\Models\Comment;
use App\Models\ContentReport;
use App\Models\Post;
use App\Models\User;

it('publishes a post and redirects back with a success message', function () {
    $user = User::factory()->applicant()->create();

    $this->actingAs($user)
        ->from('/community')
        ->post(route('community.posts.store'), ['body' => 'Halo Komunitas'])
        ->assertRedirect('/community')
        ->assertSessionHas('success', 'Postingan berhasil diterbitkan.');

    $this->assertDatabaseHas('posts', ['user_id' => $user->id, 'body' => 'Halo Komunitas']);
});

it('allows every role to publish a post', function (Role $role) {
    $user = match ($role) {
        Role::Applicant => User::factory()->applicant()->create(),
        Role::General => User::factory()->general()->create(),
        Role::Employer => User::factory()->employer()->create(),
        Role::Admin => User::factory()->admin()->create(),
    };

    $this->actingAs($user)
        ->from('/community')
        ->post(route('community.posts.store'), ['body' => 'Halo dari semua peran'])
        ->assertRedirect('/community');

    $this->assertDatabaseHas('posts', ['user_id' => $user->id]);
})->with([
    'applicant' => [Role::Applicant],
    'general' => [Role::General],
    'employer' => [Role::Employer],
    'admin' => [Role::Admin],
]);

it('rejects a post longer than 1000 characters over HTTP', function () {
    $user = User::factory()->applicant()->create();

    $this->actingAs($user)
        ->from('/community')
        ->post(route('community.posts.store'), ['body' => str_repeat('a', 1001)])
        ->assertRedirect('/community')
        ->assertSessionHasErrors('body');

    expect(Post::query()->count())->toBe(0);
});

it('redirects guests away from publishing', function () {
    $this->post(route('community.posts.store'), ['body' => 'Halo'])
        ->assertRedirect(route('login'));
});

it('lets the author delete their own post', function () {
    $user = User::factory()->applicant()->create();
    $post = Post::factory()->for($user)->create();

    $this->actingAs($user)
        ->from('/community')
        ->delete(route('community.posts.destroy', $post))
        ->assertRedirect('/community')
        ->assertSessionHas('success', 'Postingan berhasil dihapus.');

    expect(Post::query()->count())->toBe(0);
});

it('forbids deleting someone else\'s post', function () {
    $author = User::factory()->applicant()->create();
    $other = User::factory()->applicant()->create();
    $post = Post::factory()->for($author)->create();

    $this->actingAs($other)
        ->delete(route('community.posts.destroy', $post))
        ->assertForbidden();

    $this->assertModelExists($post);
});

it('publishes a comment on a post', function () {
    $author = User::factory()->applicant()->create();
    $commenter = User::factory()->general()->create();
    $post = Post::factory()->for($author)->create();

    $this->actingAs($commenter)
        ->from('/community')
        ->post(route('community.comments.store', $post), ['body' => 'Setuju, terima kasih!'])
        ->assertRedirect('/community')
        ->assertSessionHas('success', 'Komentar berhasil diterbitkan.');

    $this->assertDatabaseHas('comments', [
        'post_id' => $post->id,
        'user_id' => $commenter->id,
        'body' => 'Setuju, terima kasih!',
    ]);
});

it('lets the author delete their own comment but forbids others', function () {
    $author = User::factory()->applicant()->create();
    $other = User::factory()->general()->create();
    $comment = Comment::factory()->for($author)->create();

    $this->actingAs($other)
        ->delete(route('community.comments.destroy', $comment))
        ->assertForbidden();

    $this->actingAs($author)
        ->from('/community')
        ->delete(route('community.comments.destroy', $comment))
        ->assertRedirect('/community')
        ->assertSessionHas('success', 'Komentar berhasil dihapus.');

    expect(Comment::query()->count())->toBe(0);
});

it('stores a report against a post and against a comment', function () {
    $reporter = User::factory()->general()->create();
    $post = Post::factory()->create();
    $comment = Comment::factory()->for($post)->create();

    $this->actingAs($reporter)
        ->from('/community')
        ->post(route('community.posts.reports.store', $post), ['reason' => 'Konten spam'])
        ->assertRedirect('/community')
        ->assertSessionHas('success', 'Laporan berhasil dikirim. Terima kasih atas kepedulian Anda.');

    $this->actingAs($reporter)
        ->from('/community')
        ->post(route('community.comments.reports.store', $comment), ['reason' => 'Komentar kasar'])
        ->assertRedirect('/community');

    expect(ContentReport::query()->count())->toBe(2);
});

it('forbids reporting own post or comment', function () {
    $author = User::factory()->general()->create();
    $post = Post::factory()->for($author)->create();
    $comment = Comment::factory()->for($post)->for($author)->create();

    $this->actingAs($author)
        ->from('/community')
        ->post(route('community.posts.reports.store', $post), ['reason' => 'Konten spam'])
        ->assertForbidden();

    $this->actingAs($author)
        ->from('/community')
        ->post(route('community.comments.reports.store', $comment), ['reason' => 'Komentar kasar'])
        ->assertForbidden();

    expect(ContentReport::query()->count())->toBe(0);
});

it('requires a reason when reporting over HTTP', function () {
    $reporter = User::factory()->general()->create();
    $post = Post::factory()->create();

    $this->actingAs($reporter)
        ->from('/community')
        ->post(route('community.posts.reports.store', $post), ['reason' => ''])
        ->assertRedirect('/community')
        ->assertSessionHasErrors('reason');

    expect(ContentReport::query()->count())->toBe(0);
});

it('rate limits repeated reports', function () {
    $reporter = User::factory()->general()->create();
    $posts = Post::factory()->count(6)->create();

    foreach ($posts as $post) {
        $this->actingAs($reporter)
            ->from('/community')
            ->post(route('community.posts.reports.store', $post), ['reason' => 'Laporan berulang']);
    }

    $this->actingAs($reporter)
        ->from('/community')
        ->post(route('community.posts.reports.store', $posts->last()), ['reason' => 'Satu lagi'])
        ->assertTooManyRequests();
});
