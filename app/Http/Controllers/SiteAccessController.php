<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteAccessController extends Controller
{
    public function show(): View|RedirectResponse
    {
        if ((string) config('site-access.password') === '') {
            return redirect()->route('home');
        }

        return view('site-access');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate(['password' => ['required', 'string', 'max:255']]);

        if (! hash_equals((string) config('site-access.password'), (string) $request->input('password'))) {
            return back()->withErrors(['password' => 'The staging password is incorrect.']);
        }

        $request->session()->regenerate();
        $request->session()->put(config('site-access.session_key'), true);

        return redirect()->intended(route('home'));
    }
}
