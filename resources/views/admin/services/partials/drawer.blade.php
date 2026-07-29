<div id="{{ $drawerId }}" data-admin-drawer class="fixed inset-0 z-[100] hidden" aria-hidden="true">
    <button type="button" data-close-drawer class="absolute inset-0 bg-slate-950/55" aria-label="Close service editor"></button>
    <aside class="absolute right-0 top-0 h-full w-full max-w-4xl overflow-y-auto bg-slate-100 shadow-2xl">
        <div class="sticky top-0 z-20 flex items-center justify-between border-b border-slate-200 bg-white px-4 py-4 sm:px-6">
            <div>
                <p class="text-xs font-bold uppercase tracking-wide text-[#B7791F]">{{ $service->practice === 'immigration' ? 'Immigration service' : 'Privacy & Compliance service' }}</p>
                <h2 class="mt-1 font-serif text-2xl font-bold">Edit {{ $service->title }}</h2>
            </div>
            <button type="button" data-close-drawer class="h-10 w-10 rounded-full border border-slate-200 text-xl">&times;</button>
        </div>

        <form method="POST" enctype="multipart/form-data" action="{{ route('admin.services.update', $service) }}" class="grid gap-6 p-4 sm:p-6">
            @csrf
            @method('PATCH')

            <div class="rounded-xl border border-blue-200 bg-blue-50 p-4 text-sm leading-6 text-blue-900">
                <strong>Public page:</strong>
                <a href="{{ Route::has($service->route_name) ? route($service->route_name) : '#' }}" target="_blank" class="underline">{{ $service->route_name }}</a>.
                Switch on managed content when the changes are ready to appear publicly.
            </div>

            <div class="grid gap-5 rounded-xl border border-slate-200 bg-white p-5 sm:grid-cols-2 sm:p-6">
                <label class="grid gap-2 text-sm font-bold sm:col-span-2">Service title
                    <input name="title" required value="{{ old('title', $service->title) }}" class="w-full rounded-md border-slate-300">
                </label>
                <label class="grid gap-2 text-sm font-bold sm:col-span-2">Eyebrow
                    <input name="eyebrow" value="{{ old('eyebrow', $service->eyebrow) }}" class="w-full rounded-md border-slate-300">
                </label>
                <label class="grid gap-2 text-sm font-bold sm:col-span-2">What this service is
                    <textarea name="definition" rows="4" class="w-full rounded-md border-slate-300">{{ old('definition', $service->definition) }}</textarea>
                </label>
                <label class="grid gap-2 text-sm font-bold sm:col-span-2">Service description
                    <textarea name="description" rows="7" class="w-full rounded-md border-slate-300">{{ old('description', $service->description) }}</textarea>
                </label>
                <label class="grid gap-2 text-sm font-bold sm:col-span-2">Service workstreams <span class="font-normal text-slate-500">One item per line</span>
                    <textarea name="items" rows="9" class="w-full rounded-md border-slate-300">{{ old('items', implode("\n", $service->items ?? [])) }}</textarea>
                </label>
                <label class="grid gap-2 text-sm font-bold sm:col-span-2">Legal service notice
                    <textarea name="notice" rows="4" class="w-full rounded-md border-slate-300">{{ old('notice', $service->notice) }}</textarea>
                </label>
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                @foreach (['primary' => 'Primary hero image', 'secondary' => 'Supporting image'] as $slot => $label)
                    @php($field = $slot.'_image_path')
                    <label class="grid gap-3 rounded-xl border border-slate-200 bg-white p-5 text-sm font-bold">
                        {{ $label }}
                        <img data-service-image-preview src="{{ $service->imageUrl($field) ?: config('site-images.professional_workspace') }}" alt="{{ $label }} preview" class="aspect-[16/10] w-full rounded-lg bg-slate-100 object-cover">
                        <input data-service-image-input type="file" name="{{ $slot }}_image" accept="image/jpeg,image/png,image/webp" class="w-full rounded-md border border-slate-300 bg-white p-3 font-normal">
                        <span class="text-xs font-normal text-slate-500">JPG, PNG, or WebP up to 6 MB. Use contextual imagery without identifiable faces.</span>
                    </label>
                @endforeach
            </div>

            <div class="-mx-4 flex flex-col gap-3 border-t border-slate-200 bg-white px-4 py-4 sm:-mx-6 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                <label class="flex items-center gap-3 rounded-lg bg-slate-50 px-4 py-3 text-sm font-bold">
                    <input type="hidden" name="is_published" value="0">
                    <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $service->is_published)) class="rounded border-slate-300 text-[#0F2486]">
                    Use managed content on the public page
                </label>
                <button class="rounded-md bg-[#0F2486] px-6 py-4 font-bold text-white">Save Service Changes</button>
            </div>
        </form>
    </aside>
</div>

@once
    <script>
        document.addEventListener('change', (event) => {
            const input = event.target.closest('[data-service-image-input]');
            if (!input || !input.files?.[0]) return;

            const preview = input.closest('label')?.querySelector('[data-service-image-preview]');
            if (!preview) return;

            if (preview.dataset.objectUrl) URL.revokeObjectURL(preview.dataset.objectUrl);
            const objectUrl = URL.createObjectURL(input.files[0]);
            preview.dataset.objectUrl = objectUrl;
            preview.src = objectUrl;
        });
    </script>
@endonce
