@php
    $fallbackImage = config('site-images.professional_workspace');
    $categoryByLabel = collect($categories)->mapWithKeys(
        fn ($category, $slug) => [$category['label'] => ['slug' => $slug] + $category]
    );
@endphp

<div data-resource-result-content>
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3 text-sm text-slate-600">
        <p>
            <strong class="text-slate-950">{{ $managedResources->total() }}</strong>
            {{ Str::plural('resource', $managedResources->total()) }}
            @if($search) matching “{{ $search }}” @endif
        </p>
        @if($managedResources->lastPage() > 1)
            <p>Page {{ $managedResources->currentPage() }} of {{ $managedResources->lastPage() }}</p>
        @endif
    </div>

    @if($managedResources->count())
        <div class="grid items-stretch gap-7 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($managedResources as $resource)
                @php($category = $categoryByLabel->get($resource->category))
                <a href="{{ route('resources.show', $resource) }}" aria-label="Read {{ $resource->title }}" class="orina-card-hover group flex h-full min-w-0 flex-col overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-[0_14px_35px_rgba(15,36,134,0.07)] focus:outline-none focus:ring-2 focus:ring-[#0F2486] focus:ring-offset-2">
                    <div class="orina-image-frame aspect-square rounded-none bg-[#EEF3FF] p-3 sm:p-5">
                        <x-public.responsive-image
                            :src="$resource->image_url ?: ($category['image'] ?? $fallbackImage)"
                            :alt="$resource->title . ' legal resource thumbnail'"
                            :fallback="$fallbackImage"
                            fit="contain"
                            loading="lazy"
                            class="transition duration-500 group-hover:scale-[1.02]"
                        />
                        <div class="absolute inset-0 bg-gradient-to-t from-[#07144F]/25 via-transparent to-transparent" aria-hidden="true"></div>
                    </div>
                    <div class="flex flex-1 flex-col p-6 sm:p-7">
                        <div class="flex items-center justify-between gap-4"><p class="text-xs font-bold uppercase tracking-wide text-[#B7791F]">{{ $resource->category }}</p><span class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-[#0F2486]/10 text-[#0F2486] transition group-hover:bg-[#0F2486] group-hover:text-white" aria-hidden="true">→</span></div>
                        <h2 class="mt-3 font-serif text-2xl font-bold text-slate-950 transition group-hover:text-[#0F2486]">{{ $resource->title }}</h2>
                        <p class="mt-4 flex-1 leading-8 text-slate-600">{{ $resource->summary }}</p>
                        <p class="mt-6 border-t border-slate-100 pt-4 text-xs font-semibold uppercase tracking-[0.12em] text-slate-400">Updated {{ $resource->updated_at->format('M Y') }}</p>
                    </div>
                </a>
            @endforeach
        </div>

        @if($managedResources->hasPages())
            <nav data-resource-pagination class="mt-10" aria-label="Resource result pages">
                {{ $managedResources->onEachSide(1)->links() }}
            </nav>
        @endif
    @else
        <div class="rounded-xl border border-slate-200 bg-white px-6 py-14 text-center">
            <h2 class="font-serif text-2xl font-bold text-slate-950">No resources match your search.</h2>
            <p class="mt-3 text-slate-600">Try a broader term, choose another category, or clear the filters.</p>
            <a href="{{ route('resources') }}" class="mt-6 inline-flex rounded-md bg-[#0F2486] px-5 py-3 text-sm font-bold text-white">Clear search</a>
        </div>
    @endif
</div>
