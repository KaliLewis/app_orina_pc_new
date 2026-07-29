<x-app-layout>
    <x-slot name="header">
        <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#B7791F]">Administration</p>
        <h1 class="mt-2 font-serif text-3xl font-bold text-slate-950">Dashboard</h1>
        <p class="mt-2 text-sm text-slate-600">Resources, authorized users, and application health.</p>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-7xl space-y-8 px-4 sm:px-6 lg:px-8">
            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                @foreach ([
                    ['label' => 'Total resources', 'value' => $totalResources, 'detail' => 'Published and draft content'],
                    ['label' => 'Published resources', 'value' => $publishedResources, 'detail' => 'Visible in the resource library'],
                    ['label' => 'Authorized users', 'value' => $totalUsers, 'detail' => 'Admin accounts'],
                    ['label' => 'Verified users', 'value' => $verifiedUsers, 'detail' => 'Email verification complete'],
                ] as $metric)
                    <article class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                        <p class="text-xs font-bold uppercase tracking-wide text-slate-500">{{ $metric['label'] }}</p>
                        <p class="mt-3 text-4xl font-bold text-[#0F2486]">{{ number_format($metric['value']) }}</p>
                        <p class="mt-2 text-sm text-slate-500">{{ $metric['detail'] }}</p>
                    </article>
                @endforeach
            </div>

            <div class="grid gap-6 lg:grid-cols-[1.15fr_0.85fr]">
                <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wide text-[#B7791F]">Content health</p>
                            <h2 class="mt-2 font-serif text-2xl font-bold text-slate-950">Resource library</h2>
                        </div>
                        @can('resources.view')
                            <a href="{{ route('admin.resources.index') }}" class="rounded-md bg-[#0F2486] px-4 py-2 text-sm font-bold text-white">Manage Resources</a>
                        @endcan
                    </div>
                    <div class="mt-7 grid gap-4 sm:grid-cols-3">
                        <div class="rounded-lg bg-blue-50 p-5"><p class="text-sm font-semibold text-slate-600">Published</p><p class="mt-2 text-3xl font-bold text-[#0F2486]">{{ $publishedResources }}</p></div>
                        <div class="rounded-lg bg-amber-50 p-5"><p class="text-sm font-semibold text-slate-600">Drafts</p><p class="mt-2 text-3xl font-bold text-[#94600F]">{{ $draftResources }}</p></div>
                        <div class="rounded-lg bg-slate-100 p-5"><p class="text-sm font-semibold text-slate-600">Total</p><p class="mt-2 text-3xl font-bold text-slate-800">{{ $totalResources }}</p></div>
                    </div>
                </section>

                <section class="rounded-xl bg-gradient-to-br from-[#07144F] to-[#0F2486] p-6 text-white shadow-sm sm:p-8">
                    <p class="text-xs font-bold uppercase tracking-wide text-[#D6A23A]">Application health</p>
                    <h2 class="mt-2 font-serif text-2xl font-bold">{{ $healthyChecks }}/{{ $healthChecks->count() }} checks healthy</h2>
                    <div class="mt-6 space-y-3">
                        @foreach ($healthChecks as $check)
                            <div class="flex items-center justify-between gap-4 rounded-lg border border-white/15 bg-white/[0.07] p-4">
                                <div><p class="font-bold">{{ $check['label'] }}</p><p class="mt-1 text-xs text-blue-100">{{ $check['detail'] }}</p></div>
                                <span class="rounded-full px-3 py-1 text-xs font-bold {{ $check['healthy'] ? 'bg-emerald-400/20 text-emerald-100' : 'bg-red-400/20 text-red-100' }}">{{ $check['healthy'] ? 'Healthy' : 'Attention' }}</span>
                            </div>
                        @endforeach
                    </div>
                </section>
            </div>

            <div class="grid gap-6 xl:grid-cols-2">
                <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-200 px-6 py-5"><p class="text-xs font-bold uppercase tracking-wide text-[#B7791F]">Latest content</p><h2 class="mt-2 font-serif text-2xl font-bold">Recent resources</h2></div>
                    <div class="divide-y divide-slate-100">
                        @forelse($recentResources as $resource)
                            <div class="flex items-center justify-between gap-4 px-6 py-4">
                                <div class="min-w-0"><p class="truncate font-bold text-slate-900">{{ $resource->title }}</p><p class="mt-1 text-xs text-slate-500">{{ $resource->category }} · {{ $resource->updated_at->diffForHumans() }}</p></div>
                                <span class="rounded-full px-3 py-1 text-xs font-bold {{ $resource->is_published ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">{{ $resource->is_published ? 'Published' : 'Draft' }}</span>
                            </div>
                        @empty
                            <p class="px-6 py-10 text-center text-slate-500">No resources yet.</p>
                        @endforelse
                    </div>
                </section>

                <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                    <div class="flex items-end justify-between gap-4 border-b border-slate-200 px-6 py-5">
                        <div><p class="text-xs font-bold uppercase tracking-wide text-[#B7791F]">Access</p><h2 class="mt-2 font-serif text-2xl font-bold">Recent users</h2></div>
                        @can('users.view')<a href="{{ route('admin.users.index') }}" class="text-sm font-bold text-[#0F2486]">Manage Users →</a>@endcan
                    </div>
                    <div class="divide-y divide-slate-100">
                        @forelse($recentUsers as $user)
                            <div class="flex items-center justify-between gap-4 px-6 py-4">
                                <div class="min-w-0"><p class="truncate font-bold text-slate-900">{{ $user->name }}</p><p class="mt-1 truncate text-xs text-slate-500">{{ $user->email }}</p></div>
                                <span class="rounded-full px-3 py-1 text-xs font-bold {{ $user->hasVerifiedEmail() ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">{{ $user->hasVerifiedEmail() ? 'Verified' : 'Pending' }}</span>
                            </div>
                        @empty
                            <p class="px-6 py-10 text-center text-slate-500">No users yet.</p>
                        @endforelse
                    </div>
                </section>
            </div>
        </div>
    </div>
</x-app-layout>
