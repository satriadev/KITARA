<?php

declare(strict_types=1);

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;

it('shows the community feed with posts, comments, and forms', function () {
    $viewer = User::factory()->general()->create();
    $author = User::factory()->applicant()->create(['name' => 'Penulis Postingan']);
    $post = Post::factory()->for($author)->create(['body' => 'Halo dari penulis']);
    Comment::factory()->for($post)->for($viewer)->create(['body' => 'Komentar dari pengunjung']);

    $this->actingAs($viewer)
        ->get(route('community.index'))
        ->assertOk()
        ->assertSee('Komunitas')
        ->assertSee('Penulis Postingan')
        ->assertSee('Halo dari penulis')
        ->assertSee('Komentar dari pengunjung')
        ->assertSee('Terbitkan postingan')
        ->assertSee('Kirim komentar')
        ->assertSee('Laporkan')
        ->assertSee(route('community.posts.store'), false)
        ->assertSee(route('community.comments.store', $post), false)
        ->assertSee(route('community.posts.reports.store', $post), false);
});

it('hides the report action on own content', function () {
    $author = User::factory()->general()->create();
    $post = Post::factory()->for($author)->create();
    $comment = Comment::factory()->for($post)->for($author)->create();

    $this->actingAs($author)
        ->get(route('community.index'))
        ->assertOk()
        ->assertDontSee(route('community.posts.reports.store', $post), false)
        ->assertDontSee(route('community.comments.reports.store', $comment), false);
});

it('keeps the community sidebars neatly pinned and scrollable on desktop', function () {
    $viewer = User::factory()->general()->create();

    $this->actingAs($viewer)
        ->get(route('community.index'))
        ->assertOk()
        ->assertSee('hidden min-w-0 lg:sticky lg:top-24 lg:col-span-3 lg:block', false)
        ->assertSee('min-w-0 lg:sticky lg:top-24 lg:col-span-3', false)
        ->assertSee('lg:max-h-[calc(100vh-7rem)] lg:overflow-y-auto', false)
        ->assertSee('Navigasi dan topik komunitas')
        ->assertSee('Panduan Komunitas Inklusif')
        ->assertSee('<div class="bg-surface py-6 sm:py-8">', false)
        ->assertSee('scroll-mt-24', false);
});

it('toggles a post comment panel with the comment form', function () {
    $viewer = User::factory()->general()->create();
    $post = Post::factory()->for($viewer)->create(['body' => 'Postingan untuk toggle komentar']);

    $this->actingAs($viewer)
        ->get(route('community.index'))
        ->assertOk()
        ->assertSee('x-data="postComments"', false)
        ->assertSee('x-on:click="toggle()"', false)
        ->assertSee('Lihat komentar (0)', false)
        ->assertSee('Sembunyikan komentar', false)
        ->assertSee('aria-controls="comments-panel-'.$post->id.'"', false)
        ->assertSee('id="comments-panel-'.$post->id.'"', false)
        ->assertSee('x-show="open"', false)
        ->assertSee('Kirim komentar');
});

it('shows an empty state when there are no posts yet', function () {
    $viewer = User::factory()->applicant()->create();

    $this->actingAs($viewer)
        ->get(route('community.index'))
        ->assertOk()
        ->assertSee('Belum ada postingan');
});

it('redirects guests away from the community feed', function () {
    $this->get(route('community.index'))
        ->assertRedirect(route('login'));
});

it('only shows delete controls on own posts and comments', function () {
    $viewer = User::factory()->general()->create();
    $ownPost = Post::factory()->for($viewer)->create(['body' => 'Postingan sendiri']);
    $ownComment = Comment::factory()->for($ownPost)->for($viewer)->create(['body' => 'Komentar sendiri']);
    $otherPost = Post::factory()->create(['body' => 'Postingan orang lain']);

    $this->actingAs($viewer)
        ->get(route('community.index'))
        ->assertOk()
        ->assertSee(route('community.posts.destroy', $ownPost).'"', false)
        ->assertSee(route('community.comments.destroy', $ownComment).'"', false)
        ->assertDontSee(route('community.posts.destroy', $otherPost).'"', false);
});

it('shows validation errors when publishing an empty post', function () {
    $viewer = User::factory()->general()->create();

    $this->actingAs($viewer)
        ->from(route('community.index'))
        ->post(route('community.posts.store'), ['body' => ''])
        ->assertRedirect(route('community.index'))
        ->assertSessionHasErrors('body');

    $response = $this->actingAs($viewer)
        ->from(route('community.index'))
        ->followingRedirects()
        ->post(route('community.posts.store'), ['body' => '']);

    $response->assertOk()
        ->assertSee('Isi postingan wajib diisi.');
});
