<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-xs font-bold uppercase tracking-wide text-[#B7791F]">Administration</p>
                <h1 class="mt-2 font-serif text-3xl font-bold">Users</h1>
            </div>
            @can('create', App\Models\User::class)
                <button type="button" data-open-drawer="user-create" class="rounded-lg bg-[#0F2486] px-5 py-3 text-sm font-bold text-white shadow-lg shadow-blue-950/15 transition hover:-translate-y-0.5 hover:bg-[#223389]">Add user</button>
            @endcan
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 p-4 text-sm font-semibold text-emerald-800">{{ session('status') }}</div>
            @endif

            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-[0_18px_50px_rgba(15,36,134,0.08)]">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
                            <tr><th class="px-6 py-4">User</th><th class="px-6 py-4">Role</th><th class="px-6 py-4">Status</th><th class="px-6 py-4">Added</th><th class="px-6 py-4 text-right">Actions</th></tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($users as $user)
                                <tr>
                                    <td class="px-6 py-4">
                                        <a href="{{ route('admin.users.show', $user) }}" class="font-bold text-slate-900 hover:text-[#0F2486]">{{ $user->name }}</a>
                                        <p class="mt-1 text-xs text-slate-500">{{ $user->email }}</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        @forelse ($user->roles as $role)
                                            <span class="rounded-full bg-[#0F2486]/10 px-3 py-1 text-xs font-bold text-[#0F2486]">{{ str($role->name)->replace('-', ' ')->title() }}</span>
                                        @empty
                                            <span class="text-slate-400">No role</span>
                                        @endforelse
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="rounded-full px-3 py-1 text-xs font-bold {{ $user->email_verified_at ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                            {{ $user->email_verified_at ? 'Active' : 'Unverified' }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-slate-500">{{ $user->created_at->format('M j, Y') }}</td>
                                    <td class="px-6 py-4">
                                        <div class="flex justify-end gap-2">
                                            <a href="{{ route('admin.users.show', $user) }}" class="rounded-md border border-slate-300 px-3 py-2 font-semibold hover:bg-slate-50">View</a>
                                            @can('update', $user)
                                                @unless($user->email_verified_at)
                                                    <form method="POST" action="{{ route('admin.users.verify-email', $user) }}">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="rounded-md border border-emerald-200 px-3 py-2 font-semibold text-emerald-700 hover:bg-emerald-50">Verify email</button>
                                                    </form>
                                                @endunless
                                            @endcan
                                            @can('update', $user)<button type="button" data-open-drawer="user-{{ $user->id }}" class="rounded-md border border-slate-300 px-3 py-2 font-semibold hover:bg-slate-50">Edit</button>@endcan
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="px-6 py-14 text-center text-slate-500">No users have been created.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="mt-6">{{ $users->links() }}</div>
        </div>
    </div>

    @can('create', App\Models\User::class)
        @include('admin.users.partials.drawer', ['drawerId' => 'user-create', 'user' => null])
    @endcan
    @foreach ($users as $user)
        @can('update', $user)
            @include('admin.users.partials.drawer', ['drawerId' => 'user-'.$user->id, 'user' => $user])
        @endcan
    @endforeach
    @include('admin.shared.drawer-script')
</x-app-layout>
