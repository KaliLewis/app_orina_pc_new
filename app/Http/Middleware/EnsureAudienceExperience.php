<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Laravel\Pennant\Feature;
use Symfony\Component\HttpFoundation\Response;

class EnsureAudienceExperience
{
    public function handle(Request $request, Closure $next, string $experience): Response
    {
        if ($request->query('experience') === $experience) {
            $request->session()->put('visitor_audience', $experience);
        }

        $audience = $request->session()->get('visitor_audience');

        if (! $audience) {
            $request->session()->put('visitor_audience', $experience);
            $audience = $experience;
        }

        if (! Feature::for($audience)->active("{$experience}-experience")) {
            return redirect()->route(
                $audience === 'business'
                    ? 'privacy-compliance.index'
                    : 'immigration.index'
            );
        }

        return $next($request);
    }
}
