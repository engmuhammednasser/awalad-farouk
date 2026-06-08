<?php

namespace App\Http\Middleware;

use App\Models\Redirect;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class HandleRedirects
{
    public function handle(Request $request, Closure $next): Response
    {
        $path = ltrim($request->getPathInfo(), '/');

        if ($path === '' || $path === '/') {
            return $next($request);
        }

        $redirect = Redirect::query()
            ->where('old_path', $path)
            ->where('is_active', true)
            ->first();

        if ($redirect) {
            $newUrl = url($redirect->new_path);

            return redirect($newUrl, $redirect->status_code);
        }

        return $next($request);
    }
}
