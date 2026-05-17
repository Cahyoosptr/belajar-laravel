@props(['active' => false])

<a
    {{ $attributes }}
    class="{{ $active
        ? 'bg-gray-900 text-white px-4 py-2 rounded-lg'
        : 'text-gray-300 hover:bg-white/5 hover:text-white px-4 py-2 rounded-lg' }}"
>

    {{ $slot }}

</a>