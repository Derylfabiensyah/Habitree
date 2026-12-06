@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-[#E5DDD0] bg-[#FAF6EE]/60 text-[#1C1917] focus:border-[#15803D] focus:ring-[#15803D]/30 rounded-xl shadow-xs']) }}>
