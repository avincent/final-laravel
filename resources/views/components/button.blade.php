<button {{ $attributes->merge([
    'class' => 'px-4 py-2 rounded-md text-white bg-blue-500 hover:bg-blue-600 cursor-pointer transition-colors'
]) }}>
    {{ $slot }}
</button>
