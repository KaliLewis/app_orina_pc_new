<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center rounded-md border border-transparent bg-red-700 px-5 py-3 text-xs font-bold uppercase text-white transition hover:bg-red-600 focus:outline-none focus:ring-2 focus:ring-red-600 focus:ring-offset-2 active:bg-red-800']) }}>
    {{ $slot }}
</button>
