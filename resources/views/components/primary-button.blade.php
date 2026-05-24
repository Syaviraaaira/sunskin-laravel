<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-4 py-2.5 bg-sun-600 border border-transparent rounded-lg font-semibold text-sm text-white transition-all duration-200 hover:bg-sun-700 focus:bg-sun-700 active:bg-sun-900 focus:outline-none focus:ring-2 focus:ring-sun-500 focus:ring-offset-2 shadow-sm']) }}>
    {{ $slot }}
</button>
