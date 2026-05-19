<button {{ $attributes->merge(['type' => 'button', 'class' => 'px-5 py-3 rounded-xl text-sm font-medium text-gray-300 bg-white/5 border border-white/10 hover:bg-white/10 hover:text-white transition-all duration-200']) }}>
    {{ $slot }}
</button>
