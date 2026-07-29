<?php

namespace App\Http\Middleware;

use App\Models\ContentPage;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;

class UseManagedPageContent
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! $request->isMethod('GET') || ! Schema::hasColumn('content_pages', 'route_name')) {
            return $response;
        }

        if ($request->boolean('cms_design_preview') && $request->user()?->can('pages.view')) {
            return $response;
        }

        $routeName = $request->route()?->getName();
        if (! $routeName || str_starts_with($routeName, 'admin.') || str_starts_with($routeName, 'pages.')) {
            return $response;
        }

        if (in_array($routeName, [
            'immigration.family',
            'immigration.adjustment',
            'immigration.naturalization',
            'immigration.humanitarian',
            'privacy-compliance.data-privacy',
            'privacy-compliance.regulatory',
            'privacy-compliance.healthcare',
            'privacy-compliance.ai-governance',
            'privacy-compliance.cybersecurity',
            'privacy-compliance.contracts',
        ], true)) {
            return $response;
        }

        $page = ContentPage::query()
            ->where('route_name', $routeName)
            ->where('is_published', true)
            ->first();

        if (! $page) {
            return $response;
        }

        return response()->view('pages.managed-content', [
            'title' => $page->title,
            'eyebrow' => $page->eyebrow,
            'summary' => $page->summary,
            'content' => $page->content,
            'imagePath' => $page->image_path,
            'attachmentPath' => null,
            'attachmentName' => null,
            'attachmentSize' => null,
        ]);
    }
}
