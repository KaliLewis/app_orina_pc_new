<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center justify-center rounded-md border border-slate-300 bg-white px-5 py-3 text-xs font-bold uppercase text-slate-700 shadow-sm transition hover:border-[#0F2486]/40 hover:bg-slate-50 hover:text-[#0F2486] focus:outline-none focus:ring-2 focus:ring-[#0F2486] focus:ring-offset-2 disabled:opacity-25']) }}>
    {{ $slot }}
</button>
