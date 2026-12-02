<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center justify-center px-5 py-2.5 bg-white border border-ink-300 rounded-xl font-semibold text-sm text-ink-800 tracking-wide hover:bg-ink-100 hover:border-ink-400 focus:outline-none focus:ring-2 focus:ring-primary-600/30 focus:ring-offset-2 transition-colors duration-150 shadow-2xs disabled:opacity-40']) }}>
    {{ $slot }}
</button>
