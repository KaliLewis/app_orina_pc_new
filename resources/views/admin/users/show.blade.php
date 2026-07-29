<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-xs font-bold uppercase tracking-wide text-[#B7791F]">User profile</p>
                <h1 class="mt-2 font-serif text-3xl font-bold">{{ $user->name }}</h1>
            </div>
            <a href="{{ route('admin.users.index') }}" class="rounded-lg bg-[#0F2486] px-5 py-3 text-sm font-bold text-white hover:bg-[#223389]">Manage users</a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-4xl space-y-6 px-4 sm:px-6 lg:px-8">
            @if (session('status'))<div class="rounded-lg border border-emerald-200 bg-emerald-50 p-4 text-sm font-semibold text-emerald-800">{{ session('status') }}</div>@endif
            <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                <dl class="grid gap-6 sm:grid-cols-2">
                    <div><dt class="text-xs font-bold uppercase tracking-wide text-slate-500">Full name</dt><dd class="mt-2 font-semibold text-slate-900">{{ $user->name }}</dd></div>
                    <div><dt class="text-xs font-bold uppercase tracking-wide text-slate-500">Email</dt><dd class="mt-2 font-semibold text-slate-900">{{ $user->email }}</dd></div>
                    <div><dt class="text-xs font-bold uppercase tracking-wide text-slate-500">Role</dt><dd class="mt-2 font-semibold text-slate-900">{{ $user->roles->map(fn ($role) => str($role->name)->replace('-', ' ')->title())->join(', ') ?: 'No role assigned' }}</dd></div>
                    <div><dt class="text-xs font-bold uppercase tracking-wide text-slate-500">Account status</dt><dd class="mt-2 font-semibold text-slate-900">{{ $user->email_verified_at ? 'Active and verified' : 'Awaiting verification' }}</dd></div>
                    <div><dt class="text-xs font-bold uppercase tracking-wide text-slate-500">Created</dt><dd class="mt-2 font-semibold text-slate-900">{{ $user->created_at->format('F j, Y \\a\\t g:i A') }}</dd></div>
                    <div><dt class="text-xs font-bold uppercase tracking-wide text-slate-500">Last updated</dt><dd class="mt-2 font-semibold text-slate-900">{{ $user->updated_at->diffForHumans() }}</dd></div>
                </dl>
            </section>

            <div class="flex flex-wrap items-center justify-between gap-4">
                <a href="{{ route('admin.users.index') }}" class="text-sm font-bold text-[#0F2486] hover:underline">← Back to users</a>
                <div class="flex flex-wrap gap-3">
                @can('update', $user)
                    @unless($user->email_verified_at)
                        <form method="POST" action="{{ route('admin.users.verify-email', $user) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="rounded-lg border border-emerald-200 px-5 py-3 text-sm font-bold text-emerald-700 hover:bg-emerald-50">Verify email</button>
                        </form>
                    @endunless
                @endcan
                @can('delete', $user)
                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Permanently delete {{ addslashes($user->name) }}? This cannot be undone.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="rounded-lg border border-red-200 px-5 py-3 text-sm font-bold text-red-700 hover:bg-red-50">Delete user</button>
                    </form>
                @endcan
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
