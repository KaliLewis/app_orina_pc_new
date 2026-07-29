<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Resource;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $databaseHealthy = true;
        try {
            DB::connection()->getPdo();
        } catch (\Throwable) {
            $databaseHealthy = false;
        }

        $healthChecks = collect([
            ['label' => 'Database', 'healthy' => $databaseHealthy, 'detail' => $databaseHealthy ? 'Connection available' : 'Connection unavailable'],
            ['label' => 'Application key', 'healthy' => filled(config('app.key')), 'detail' => filled(config('app.key')) ? 'Encryption configured' : 'APP_KEY is missing'],
            ['label' => 'Public storage', 'healthy' => is_link(public_path('storage')) || is_dir(public_path('storage')), 'detail' => (is_link(public_path('storage')) || is_dir(public_path('storage'))) ? 'Storage link available' : 'Run storage:link'],
            ['label' => 'Debug mode', 'healthy' => ! config('app.debug'), 'detail' => config('app.debug') ? 'Enabled — disable in production' : 'Disabled'],
        ]);

        return view('admin.dashboard', [
            'totalResources' => Resource::query()->count(),
            'publishedResources' => Resource::query()->where('is_published', true)->count(),
            'draftResources' => Resource::query()->where('is_published', false)->count(),
            'totalUsers' => User::query()->count(),
            'verifiedUsers' => User::query()->whereNotNull('email_verified_at')->count(),
            'recentResources' => Resource::query()->latest()->limit(6)->get(),
            'recentUsers' => User::query()->latest()->limit(6)->get(),
            'healthChecks' => $healthChecks,
            'healthyChecks' => $healthChecks->where('healthy', true)->count(),
        ]);
    }
}
