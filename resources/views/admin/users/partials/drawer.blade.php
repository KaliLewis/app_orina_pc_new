@php($editing = $user !== null)
<div id="{{ $drawerId }}" data-admin-drawer class="fixed inset-0 z-[100] hidden" aria-hidden="true">
    <button type="button" data-close-drawer class="absolute inset-0 bg-slate-950/60 backdrop-blur-sm" aria-label="Close drawer"></button>
    <aside class="absolute right-0 top-0 h-full w-full max-w-2xl overflow-y-auto bg-[#F8FAFC] shadow-2xl">
        <div class="sticky top-0 z-10 flex items-center justify-between border-b border-slate-200 bg-white/95 px-6 py-5 backdrop-blur">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#B7791F]">User management</p>
                <h2 class="mt-1 font-serif text-2xl font-bold">{{ $editing ? 'Edit user' : 'Add user' }}</h2>
            </div>
            <button type="button" data-close-drawer class="grid h-10 w-10 place-items-center rounded-full border border-slate-200 bg-white text-xl hover:bg-slate-50">&times;</button>
        </div>
        <form method="POST" action="{{ $editing ? route('admin.users.update', $user) : route('admin.users.store') }}" class="p-6">
            @csrf
            @if($editing) @method('PATCH') @endif
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="grid gap-5">
                    <label class="grid gap-2 text-sm font-bold text-slate-700">Full name
                        <input name="name" required autocomplete="name" value="{{ old('name', $user?->name) }}" class="rounded-lg border-slate-300 focus:border-[#0F2486] focus:ring-[#0F2486]">
                    </label>
                    <label class="grid gap-2 text-sm font-bold text-slate-700">Email address
                        <input type="email" name="email" required autocomplete="email" value="{{ old('email', $user?->email) }}" class="rounded-lg border-slate-300 focus:border-[#0F2486] focus:ring-[#0F2486]">
                    </label>
                    <label class="grid gap-2 text-sm font-bold text-slate-700">Role
                        <select name="role" required class="rounded-lg border-slate-300 focus:border-[#0F2486] focus:ring-[#0F2486]">
                            @foreach($roles as $role)
                                <option value="{{ $role->name }}" @selected(old('role', $user?->roles->first()?->name) === $role->name)>{{ $role->name === 'it' ? 'IT' : 'Admin' }}</option>
                            @endforeach
                        </select>
                    </label>
                    <div class="grid gap-5 sm:grid-cols-2">
                        <label class="grid gap-2 text-sm font-bold text-slate-700">Password
                            <input type="password" name="password" @required(!$editing) autocomplete="new-password" class="rounded-lg border-slate-300 focus:border-[#0F2486] focus:ring-[#0F2486]">
                            @if($editing)<span class="text-xs font-normal text-slate-500">Leave blank to keep the current password.</span>@endif
                        </label>
                        <label class="grid content-start gap-2 text-sm font-bold text-slate-700">Confirm password
                            <input type="password" name="password_confirmation" @required(!$editing) autocomplete="new-password" class="rounded-lg border-slate-300 focus:border-[#0F2486] focus:ring-[#0F2486]">
                        </label>
                    </div>
                </div>
            </div>
            <div class="mt-6 flex justify-end gap-3">
                <button type="button" data-close-drawer class="rounded-lg border border-slate-300 bg-white px-5 py-3 text-sm font-bold">Cancel</button>
                <button class="rounded-lg bg-[#0F2486] px-6 py-3 text-sm font-bold text-white shadow-lg shadow-blue-950/15 hover:bg-[#223389]">{{ $editing ? 'Save changes' : 'Create user' }}</button>
            </div>
        </form>
    </aside>
</div>
