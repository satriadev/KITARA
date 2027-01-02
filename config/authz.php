<?php

declare(strict_types=1);

use App\Models\Application;
use App\Models\Comment;
use App\Models\ContentReport;
use App\Models\Event;
use App\Models\Job;
use App\Models\Post;
use App\Models\SignLesson;
use App\Models\Training;
use App\Policies\ApplicationPolicy;
use App\Policies\CommentPolicy;
use App\Policies\ContentReportPolicy;
use App\Policies\EventPolicy;
use App\Policies\JobPolicy;
use App\Policies\PostPolicy;
use App\Policies\SignLessonPolicy;
use App\Policies\TrainingPolicy;

return [
    /*
     * Named routes without authentication. Every other named route must
     * use the auth middleware, and all routes outside this list plus the
     * auth-only routes below must use otp.verified.
     */
    'public_routes' => [
        'home',
        'about',
        'privacy',
        'terms',
        'login',
        'login.store',
        'register',
        'register.store',
    ],

    /*
     * Routes available right after login, before OTP verification:
     * OTP flow and logout.
     */
    'auth_only_routes' => [
        'otp.notice',
        'otp.verify',
        'otp.resend',
        'logout',
    ],

    /*
     * Explicit model-to-policy mapping registered by AppServiceProvider.
     */
    'policies' => [
        Job::class => JobPolicy::class,
        Application::class => ApplicationPolicy::class,
        Event::class => EventPolicy::class,
        Post::class => PostPolicy::class,
        Comment::class => CommentPolicy::class,
        ContentReport::class => ContentReportPolicy::class,
        Training::class => TrainingPolicy::class,
        SignLesson::class => SignLessonPolicy::class,
    ],
];
