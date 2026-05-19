<button {{ $attributes->merge(['type' => 'submit', 'class' => 'btn-gradient text-sm']) }}>
    {{ $slot }}
</button>
