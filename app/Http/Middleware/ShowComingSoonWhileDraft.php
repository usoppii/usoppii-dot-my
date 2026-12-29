<?php

namespace App\Http\Middleware;

use App\Models\Cv;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * While the site is a draft, visitors see a Coming soon page. Signed-in admins see the site.
 */
class ShowComingSoonWhileDraft
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        return static::applies($request) ? static::comingSoon() : $next($request);
    }

    /**
     * Whether this visitor should see the Coming soon page instead of the site.
     */
    public static function applies(Request $request): bool
    {
        return ! Cv::current()->is_published && $request->user() === null;
    }

    /**
     * The Coming soon page, kept out of search results.
     */
    public static function comingSoon(): Response
    {
        return response()->view('coming-soon', ['siteName' => Cv::current()->site_name])
            ->header('X-Robots-Tag', 'noindex');
    }
}
