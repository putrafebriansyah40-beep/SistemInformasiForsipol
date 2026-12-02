@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-ink-300 bg-white text-ink-900 placeholder-ink-400 focus:border-primary-600 focus:ring-2 focus:ring-primary-600/20 rounded-xl shadow-2xs transition-colors duration-150 px-4 py-2.5 text-sm sm:text-base disabled:bg-ink-100 disabled:text-ink-500']) }}>
