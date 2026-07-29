<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LegalService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LegalServiceController extends Controller
{
    public function index(): View
    {
        $practice = request()->string('practice')->toString();
        $practice = in_array($practice, ['immigration', 'privacy-compliance'], true)
            ? $practice
            : 'immigration';

        return view('admin.services.index', [
            'services' => LegalService::query()
                ->where('practice', $practice)
                ->orderBy('title')
                ->paginate(5)
                ->withQueryString(),
            'practice' => $practice,
            'practiceCounts' => LegalService::query()
                ->selectRaw('practice, count(*) as total')
                ->groupBy('practice')
                ->pluck('total', 'practice'),
        ]);
    }

    public function update(Request $request, LegalService $service): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:190'],
            'eyebrow' => ['nullable', 'string', 'max:120'],
            'definition' => ['nullable', 'string', 'max:3000'],
            'description' => ['nullable', 'string', 'max:12000'],
            'items' => ['nullable', 'string', 'max:12000'],
            'notice' => ['nullable', 'string', 'max:3000'],
            'primary_image' => ['nullable', 'image', 'max:6144'],
            'secondary_image' => ['nullable', 'image', 'max:6144'],
            'is_published' => ['nullable', Rule::in(['0', '1'])],
        ]);

        $data['items'] = collect(preg_split('/\r\n|\r|\n/', $data['items'] ?? ''))
            ->map(fn (string $item) => trim($item))
            ->filter()
            ->values()
            ->all();
        $data['is_published'] = $request->boolean('is_published');

        foreach (['primary_image', 'secondary_image'] as $input) {
            if ($request->hasFile($input)) {
                $data[$input.'_path'] = $request->file($input)->store(
                    'services/'.$service->practice.'/'.$service->slug,
                    'public'
                );
            }
            unset($data[$input]);
        }

        $service->update($data);

        return back()->with('status', $service->title.' updated successfully.');
    }
}
