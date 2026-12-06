<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center justify-center px-4 py-2.5 bg-white border border-[#E5DDD0] rounded-xl font-semibold text-xs text-[#1C1917] uppercase tracking-wider shadow-xs hover:bg-[#F4EFE6] focus:outline-none focus:ring-2 focus:ring-[#15803D]/30 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150 cursor-pointer']) }}>
    {{ $slot }}
</button>
