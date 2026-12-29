<?php

use App\Http\Middleware\SendAdminHostToSite;
use App\Http\Middleware\ShowComingSoonWhileDraft;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Leave the admin domain first, then check the draft switch before looking up a project or note, so drafts reveal nothing.
        $middleware->prependToPriorityList(SubstituteBindings::class, SendAdminHostToSite::class);
        $middleware->prependToPriorityList(SubstituteBindings::class, ShowComingSoonWhileDraft::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        // Unknown addresses show the Coming soon page too, so a draft site's 404 page reveals nothing.
        $exceptions->render(fn (NotFoundHttpException $exception, Request $request) => ! $request->is('admin', 'admin/*') && ShowComingSoonWhileDraft::applies($request)
            ? ShowComingSoonWhileDraft::comingSoon()
            : null);
    })->create();
