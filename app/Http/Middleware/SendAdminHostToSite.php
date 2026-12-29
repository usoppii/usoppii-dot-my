<?php

namespace App\Http\Middleware;

use App\Filament\Pages\Dashboard;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * On the admin domain, the home address opens the admin and public pages go to the main site.
 */
class SendAdminHostToSite
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $adminDomain = config('app.admin_domain');

        if (blank($adminDomain) || $request->getHost() !== $adminDomain) {
            return $next($request);
        }

        if ($request->is('/')) {
            return redirect(Dashboard::getUrl());
        }

        return redirect()->away(rtrim(config('app.url'), '/').$request->getRequestUri(), 301);
    }
}
