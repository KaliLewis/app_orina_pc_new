@props(['disabled' => false])

<input
    @disabled($disabled)
    {{ $attributes->merge(['class' => 'rounded-md border-slate-300 bg-white text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-[#0F2486] focus:ring-[#0F2486] disabled:cursor-not-allowed disabled:bg-slate-100 disabled:text-slate-500']) }}
>
