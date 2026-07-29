<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col items-stretch gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-start gap-4"><span class="inline-flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#0F2486] text-white shadow-lg shadow-blue-900/15"><svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 4h11a2 2 0 0 1 2 2v14H7a2 2 0 0 1-2-2V4Zm2 0v16m4-12h4m-4 4h4"/></svg></span><div><p class="text-xs font-bold uppercase tracking-wide text-[#B7791F]">Content library</p><h1 class="mt-1 font-serif text-3xl font-bold">Resources</h1><p class="mt-2 text-sm text-slate-600">Create, organize, publish, and maintain legal resources.</p></div></div>
            @can('resources.create')<button type="button" data-open-drawer="resource-create" class="inline-flex w-full items-center justify-center gap-2 rounded-md bg-[#0F2486] px-5 py-3 text-sm font-bold text-white shadow-lg shadow-blue-900/15 transition hover:bg-[#223389] sm:w-auto"><svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v14M5 12h14"/></svg>Create Resource</button>@endcan
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if (session('status'))<div class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 p-4 text-sm font-semibold text-emerald-800">{{ session('status') }}</div>@endif
            <nav aria-label="Resource categories" class="mb-6 flex gap-2 overflow-x-auto rounded-xl border border-slate-200 bg-white p-2 shadow-sm">
                <a href="{{ route('admin.resources.index') }}" @if (! $selectedCategory) aria-current="page" @endif class="shrink-0 rounded-full border px-4 py-2 text-sm font-bold transition {{ ! $selectedCategory ? 'border-[#0F2486] bg-[#0F2486] text-white' : 'border-slate-300 bg-white text-slate-700 hover:border-[#0F2486]' }}">All resources <span class="ml-1 opacity-70">{{ $categoryCounts->sum() }}</span></a>
                @foreach($categories as $category)
                    <a href="{{ route('admin.resources.index', ['category' => $category]) }}" @if ($selectedCategory === $category) aria-current="page" @endif class="shrink-0 rounded-full border px-4 py-2 text-sm font-bold transition {{ $selectedCategory === $category ? 'border-[#0F2486] bg-[#0F2486] text-white' : 'border-slate-300 bg-white text-slate-700 hover:border-[#0F2486]' }}">{{ $category }} <span class="ml-1 opacity-70">{{ $categoryCounts[$category] ?? 0 }}</span></a>
                @endforeach
            </nav>
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-[0_18px_45px_rgba(15,36,134,0.08)]">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 px-4 py-3 text-sm text-slate-600 sm:px-6">
                    <p>Showing <strong class="text-slate-900">{{ $resources->firstItem() ?? 0 }}–{{ $resources->lastItem() ?? 0 }}</strong> of <strong class="text-slate-900">{{ $resources->total() }}</strong> resources</p>
                    @if($resources->hasPages())<p>Page {{ $resources->currentPage() }} of {{ $resources->lastPage() }}</p>@endif
                </div>
                <div class="overflow-x-auto overscroll-x-contain">
                    <table class="min-w-[48rem] divide-y divide-slate-200 text-sm lg:min-w-full">
                        <thead class="bg-slate-50 text-left text-xs uppercase text-slate-500"><tr><th class="px-4 py-4 sm:px-6">Resource</th><th class="px-4 py-4 sm:px-6">Category</th><th class="px-4 py-4 sm:px-6">Status</th><th class="px-4 py-4 text-right sm:px-6">Actions</th></tr></thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($resources as $resource)
                            <tr class="transition hover:bg-blue-50/35">
                                    <td class="max-w-xs px-4 py-4 sm:px-6"><div class="flex items-center gap-3"><span class="inline-flex h-16 w-16 shrink-0 overflow-hidden rounded-lg border border-slate-200 bg-[#EEF3FF] p-1 shadow-sm">@if($resource->image_url)<img src="{{ $resource->image_url }}" alt="" class="h-full w-full object-contain" loading="lazy">@else<svg class="m-auto h-5 w-5 text-[#0F2486]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 4h10l2 2v14H6zM9 10h6m-6 4h6"/></svg>@endif</span><div><p class="break-words font-bold text-slate-900">{{ $resource->title }}</p><p class="mt-1 break-all text-xs text-slate-500">/{{ $resource->slug }}</p></div></div></td>
                                    <td class="whitespace-nowrap px-4 py-4 text-slate-600 sm:px-6">{{ $resource->category }}</td>
                                    <td class="whitespace-nowrap px-4 py-4 sm:px-6"><span class="rounded-full px-3 py-1 text-xs font-bold {{ $resource->is_published ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">{{ $resource->is_published ? 'Published' : 'Draft' }}</span></td>
                                    <td class="whitespace-nowrap px-4 py-4 sm:px-6"><div class="flex justify-end gap-2">@can('resources.update')<button type="button" data-open-drawer="resource-{{ $resource->id }}" class="inline-flex items-center gap-2 rounded-md border border-[#0F2486]/20 px-3 py-2 font-semibold text-[#0F2486] transition hover:bg-[#0F2486] hover:text-white"><svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m4 20 4.5-1 10-10a2.1 2.1 0 0 0-3-3l-10 10L4 20Z"/></svg>Edit</button>@endcan @can('resources.delete')<form method="POST" action="{{ route('admin.resources.destroy', $resource) }}" onsubmit="return confirm('Delete this resource?')">@csrf @method('DELETE')<button class="rounded-md border border-red-200 px-3 py-2 font-semibold text-red-700 transition hover:bg-red-50">Delete</button></form>@endcan</div></td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="px-6 py-14 text-center text-slate-500">No resources have been created.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($resources->hasPages())
                <nav class="mt-6" aria-label="Resource table pages">{{ $resources->onEachSide(1)->links() }}</nav>
            @endif
        </div>
    </div>

    @can('resources.create')
        @include('admin.resources.partials.drawer', ['drawerId' => 'resource-create', 'resource' => null])
    @endcan
    @can('resources.update')
        @foreach ($resources as $resource)
            @include('admin.resources.partials.drawer', ['drawerId' => 'resource-'.$resource->id, 'resource' => $resource])
        @endforeach
    @endcan
    @include('admin.shared.drawer-script')
</x-app-layout>
