<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AudienceController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'audience' => ['required', Rule::in(['business', 'individual'])],
        ]);

        $request->session()->put('visitor_audience', $validated['audience']);

        return redirect()->route(
            $validated['audience'] === 'business'
                ? 'privacy-compliance.index'
                : 'immigration.index'
        );
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->session()->forget('visitor_audience');

        return redirect()->route('home');
    }

    public function switch(Request $request): RedirectResponse
    {
        $audience = $request->session()->get('visitor_audience');

        if (! in_array($audience, ['business', 'individual'], true)) {
            return redirect()->route('home');
        }

        $newAudience = $audience === 'business' ? 'individual' : 'business';
        $request->session()->put('visitor_audience', $newAudience);

        return redirect()->route(
            $newAudience === 'business'
                ? 'privacy-compliance.index'
                : 'immigration.index'
        );
    }
}
