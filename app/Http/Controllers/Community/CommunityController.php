<?php

declare(strict_types=1);

namespace App\Http\Controllers\Community;

use App\Http\Controllers\Controller;
use App\Http\Requests\Community\StoreCommentRequest;
use App\Http\Requests\Community\StorePostRequest;
use App\Http\Requests\Community\StoreReportRequest;
use App\Models\Comment;
use App\Models\Post;
use App\Services\Community\PostService;
use App\Services\Community\ReportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CommunityController extends Controller
{
    public function index(PostService $posts): View
    {
        return view('community.index', ['posts' => $posts->feed()]);
    }

    public function storePost(StorePostRequest $request, PostService $posts): RedirectResponse
    {
        $user = $request->user();
        abort_if($user === null, 401);

        $posts->createPost($user, $request->body());

        return redirect()->back()->with('success', 'Postingan berhasil diterbitkan.');
    }

    public function destroyPost(Request $request, PostService $posts, Post $post): RedirectResponse
    {
        abort_unless($request->user()?->can('delete', $post) === true, 403);

        $posts->deletePost($post);

        return redirect()->back()->with('success', 'Postingan berhasil dihapus.');
    }

    public function storeComment(
        StoreCommentRequest $request,
        PostService $posts,
        Post $post,
    ): RedirectResponse {
        $user = $request->user();
        abort_if($user === null, 401);

        $posts->createComment($user, $post, $request->body());

        return redirect()->back()->with('success', 'Komentar berhasil diterbitkan.');
    }

    public function destroyComment(Request $request, PostService $posts, Comment $comment): RedirectResponse
    {
        abort_unless($request->user()?->can('delete', $comment) === true, 403);

        $posts->deleteComment($comment);

        return redirect()->back()->with('success', 'Komentar berhasil dihapus.');
    }

    public function storePostReport(
        StoreReportRequest $request,
        ReportService $reports,
        Post $post,
    ): RedirectResponse {
        $user = $request->user();
        abort_if($user === null, 401);
        abort_unless($user->can('report', $post), 403);

        $reports->report($user, $post, $request->reason());

        return redirect()->back()->with('success', 'Laporan berhasil dikirim. Terima kasih atas kepedulian Anda.');
    }

    public function storeCommentReport(
        StoreReportRequest $request,
        ReportService $reports,
        Comment $comment,
    ): RedirectResponse {
        $user = $request->user();
        abort_if($user === null, 401);
        abort_unless($user->can('report', $comment), 403);

        $reports->report($user, $comment, $request->reason());

        return redirect()->back()->with('success', 'Laporan berhasil dikirim. Terima kasih atas kepedulian Anda.');
    }
}
