<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center justify-center px-5 py-3 bg-red-500/20 border border-red-500/30 rounded-xl font-semibold text-sm text-red-400 hover:bg-red-500/30 hover:text-red-300 transition-all duration-200']) }}>
    {{ $slot }}
</button>
