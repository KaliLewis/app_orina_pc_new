<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Resource;
use App\Support\SanitizesRichText;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ResourceController extends Controller
{
    public function index(): View
    {
        $categories = array_column(config('legal-resources.categories', []), 'label');
        $selectedCategory = request()->string('category')->toString();
        $selectedCategory = in_array($selectedCategory, $categories, true) ? $selectedCategory : null;

        return view('admin.resources.index', [
            'resources' => Resource::query()
                ->when($selectedCategory, fn ($query) => $query->where('category', $selectedCategory))
                ->orderBy('category')
                ->orderBy('title')
                ->paginate(10)
                ->withQueryString(),
            'categories' => $categories,
            'selectedCategory' => $selectedCategory,
            'categoryCounts' => Resource::query()
                ->selectRaw('category, count(*) as total')
                ->groupBy('category')
                ->pluck('total', 'category'),
        ]);
    }

    public function store(Request $request, SanitizesRichText $sanitizer): RedirectResponse
    {
        $data = $this->validated($request);
        $data['content'] = $sanitizer->sanitize($data['content'] ?? '');
        $data['slug'] = $this->uniqueSlug($data['title']);
        $data['category'] = $data['category'] === 'Other' ? $data['category_other'] : $data['category'];
        unset($data['category_other'], $data['attachment']);
        $data['image_path'] = $request->file('image')?->store('resources', 'public');
        $this->storeAttachment($request, $data);
        $data['is_published'] = $request->boolean('is_published');
        Resource::query()->create($data);

        return back()->with('status', 'Resource created successfully.');
    }

    public function update(Request $request, Resource $resource, SanitizesRichText $sanitizer): RedirectResponse
    {
        $data = $this->validated($request, $resource);
        $data['content'] = $sanitizer->sanitize($data['content'] ?? '');
        $data['slug'] = $this->uniqueSlug($data['title'], $resource);
        $data['category'] = $data['category'] === 'Other' ? $data['category_other'] : $data['category'];
        unset($data['category_other'], $data['attachment']);
        if ($request->hasFile('image')) {
            if ($resource->image_path) {
                Storage::disk('public')->delete($resource->image_path);
            }
            $data['image_path'] = $request->file('image')->store('resources', 'public');
        }
        $this->storeAttachment($request, $data, $resource);
        $data['is_published'] = $request->boolean('is_published');
        $resource->update($data);

        return back()->with('status', 'Resource updated successfully.');
    }

    public function destroy(Resource $resource): RedirectResponse
    {
        Storage::disk('public')->delete(array_filter([$resource->image_path, $resource->attachment_path]));
        $resource->delete();

        return back()->with('status', 'Resource deleted successfully.');
    }

    private function validated(Request $request, ?Resource $resource = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:190'],
            'category' => ['required', 'string', Rule::in([
                ...array_column(config('legal-resources.categories', []), 'label'),
                'Other',
            ])],
            'category_other' => ['nullable', 'required_if:category,Other', 'string', 'max:120'],
            'summary' => ['required', 'string', 'max:1000'],
            'content' => ['nullable', 'string', 'max:50000'],
            'image' => ['nullable', 'image', 'max:4096'],
            'attachment' => ['nullable', 'file', 'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,txt,csv', 'max:10240'],
            'is_published' => ['nullable', 'boolean'],
        ]);
    }

    private function uniqueSlug(string $title, ?Resource $resource = null): string
    {
        $base = Str::slug($title) ?: 'resource';
        $slug = $base;
        $suffix = 2;

        while (Resource::query()->where('slug', $slug)->when($resource, fn ($query) => $query->where('id', '!=', $resource->getKey()))->exists()) {
            $slug = "{$base}-{$suffix}";
            $suffix++;
        }

        return $slug;
    }

    private function storeAttachment(Request $request, array &$data, ?Resource $resource = null): void
    {
        $file = $request->file('attachment');

        if (! $file) {
            return;
        }

        if ($resource?->attachment_path) {
            Storage::disk('public')->delete($resource->attachment_path);
        }

        $data['attachment_path'] = $file->store('resource-documents', 'public');
        $data['attachment_name'] = $file->getClientOriginalName();
        $data['attachment_mime'] = $file->getMimeType();
        $data['attachment_size'] = $file->getSize();
    }
}
