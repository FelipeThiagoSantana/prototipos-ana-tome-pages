<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2 bg-marsala border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-marsala-dark focus:bg-marsala-dark active:bg-marsala-dark focus:outline-none focus:ring-2 focus:ring-petroleo focus:ring-offset-2 disabled:opacity-50 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
