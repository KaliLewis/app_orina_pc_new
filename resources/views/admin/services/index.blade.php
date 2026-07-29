<x-app-layout>
    <x-slot name="header">
        <div class="flex items-start gap-4">
            <span class="inline-flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#0F2486] text-white shadow-lg shadow-blue-900/15">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 7h16M7 4v6m10-6v6M5 11h14v9H5zM8 15h3m2 0h3" /></svg>
            </span>
            <div><p class="text-xs font-bold uppercase tracking-wide text-[#B7791F]">Website CMS</p><h1 class="mt-1 font-serif text-3xl font-bold">Legal Services</h1><p class="mt-2 text-sm text-slate-600">Manage service content and imagery while preserving the public page design.</p></div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if (session('status'))<div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-semibold text-emerald-800 shadow-sm">{{ session('status') }}</div>@endif

            <nav aria-label="Choose service practice" class="mb-7 grid overflow-hidden rounded-xl border border-slate-200 bg-white p-1.5 shadow-sm sm:inline-grid sm:grid-cols-2">
                @foreach ([
                    'immigration' => ['label' => 'Immigration', 'icon' => 'M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18Zm0 0c2.2-2.4 3.3-5.4 3.3-9S14.2 5.4 12 3m0 18c-2.2-2.4-3.3-5.4-3.3-9S9.8 5.4 12 3M3.5 9h17M3.5 15h17'],
                    'privacy-compliance' => ['label' => 'Privacy & Compliance', 'icon' => 'M12 3 5 6v5c0 4.6 2.7 8 7 10 4.3-2 7-5.4 7-10V6l-7-3Zm-3 9 2 2 4-4'],
                ] as $value => $item)
                    <a href="{{ route('admin.services.index', ['practice' => $value]) }}" @if($practice === $value) aria-current="page" @endif class="inline-flex items-center justify-center gap-3 rounded-lg px-5 py-3 text-sm font-bold transition {{ $practice === $value ? 'bg-[#0F2486] text-white shadow-md' : 'text-slate-600 hover:bg-slate-50 hover:text-[#0F2486]' }}">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $item['icon'] }}" /></svg>
                        {{ $item['label'] }}
                        <span class="rounded-full px-2 py-0.5 text-xs {{ $practice === $value ? 'bg-white/15' : 'bg-slate-100' }}">{{ $practiceCounts[$value] ?? 0 }}</span>
                    </a>
                @endforeach
            </nav>

            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-[0_18px_45px_rgba(15,36,134,0.08)]">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 bg-gradient-to-r from-white to-blue-50/60 px-5 py-4 sm:px-6">
                    <div><p class="text-xs font-bold uppercase tracking-[0.14em] text-[#B7791F]">{{ $practice === 'immigration' ? 'Immigration services' : 'Privacy & Compliance services' }}</p><p class="mt-1 text-sm text-slate-600">Showing {{ $services->firstItem() ?? 0 }}–{{ $services->lastItem() ?? 0 }} of {{ $services->total() }}</p></div>
                    @if($services->hasPages())<span class="rounded-full bg-white px-3 py-1 text-xs font-semibold text-slate-500 shadow-sm">Page {{ $services->currentPage() }} of {{ $services->lastPage() }}</span>@endif
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-[62rem] divide-y divide-slate-200 text-sm xl:min-w-full">
                        <thead class="bg-slate-50/90 text-left text-xs uppercase tracking-wide text-slate-500">
                            <tr><th class="px-6 py-4">Service</th><th class="px-6 py-4">Content</th><th class="px-6 py-4">Images</th><th class="px-6 py-4">Status</th><th class="px-6 py-4 text-right">Actions</th></tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($services as $service)
                                <tr class="transition hover:bg-blue-50/35">
                                    <td class="px-6 py-4"><div class="flex items-center gap-4"><img src="{{ $service->imageUrl('primary_image_path') ?: config('site-images.professional_workspace') }}" alt="" class="h-14 w-20 rounded-lg bg-slate-100 object-cover shadow-sm"><div><p class="font-bold text-slate-950">{{ $service->title }}</p><p class="mt-1 text-xs text-slate-500">{{ $service->eyebrow }}</p></div></div></td>
                                    <td class="max-w-sm px-6 py-4 text-slate-600">{{ Str::limit($service->description ?: 'Designed website content remains active.', 90) }}</td>
                                    <td class="px-6 py-4"><span class="inline-flex items-center gap-2 rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600"><svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m4 16 4-4 4 4 3-3 5 5M5 20h14a1 1 0 0 0 1-1V5a1 1 0 0 0-1-1H5a1 1 0 0 0-1 1v14a1 1 0 0 0 1 1Z"/></svg>{{ collect([$service->primary_image_path, $service->secondary_image_path])->filter()->count() }}/2</span></td>
                                    <td class="px-6 py-4"><span class="rounded-full px-3 py-1 text-xs font-bold {{ $service->is_published ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">{{ $service->is_published ? 'Managed content live' : 'Designed content live' }}</span></td>
                                    <td class="px-6 py-4 text-right">@can('pages.update')<button type="button" data-open-drawer="service-{{ $service->id }}" class="inline-flex items-center gap-2 rounded-md border border-[#0F2486]/20 bg-white px-4 py-2 font-bold text-[#0F2486] shadow-sm transition hover:bg-[#0F2486] hover:text-white"><svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m4 20 4.5-1 10-10a2.1 2.1 0 0 0-3-3l-10 10L4 20Z"/></svg>Edit</button>@endcan</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="px-6 py-16 text-center text-slate-500">No services are available for this practice.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
            @if($services->hasPages())<nav class="mt-6" aria-label="Service table pages">{{ $services->onEachSide(1)->links() }}</nav>@endif
        </div>
    </div>

    @can('pages.update')
        @foreach($services as $service)
            @include('admin.services.partials.drawer', ['drawerId' => 'service-'.$service->id, 'service' => $service])
        @endforeach
    @endcan
    @include('admin.shared.drawer-script')
</x-app-layout>
