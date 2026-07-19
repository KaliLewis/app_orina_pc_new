<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center rounded-md border border-transparent bg-[#0F2486] px-5 py-3 text-xs font-bold uppercase text-white transition hover:bg-[#223389] focus:outline-none focus:ring-2 focus:ring-[#0F2486] focus:ring-offset-2 active:bg-[#0B1B66]']) }}>
    {{ $slot }}
</button>
