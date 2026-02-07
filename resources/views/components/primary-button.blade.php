<button {{ $attributes->merge(['type' => 'submit', 'class' => 'px-6 py-3 border border-transparent text-base font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700']) }}>
    {{ $slot }}
</button>
