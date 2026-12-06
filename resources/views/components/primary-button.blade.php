<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-4 py-2.5 bg-[#15803D] border border-transparent rounded-xl font-semibold text-xs text-white uppercase tracking-wider hover:bg-[#166534] focus:bg-[#166534] active:bg-[#14532D] focus:outline-none focus:ring-2 focus:ring-[#15803D]/40 focus:ring-offset-2 transition ease-in-out duration-150 cursor-pointer']) }}>
    {{ $slot }}
</button>
