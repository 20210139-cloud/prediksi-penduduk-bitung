@props(['active' => false])
<a {{ $attributes }} class="{{ $active ? 'active-nav-link nav-item' : 'text-white'}} flex items-center py-4 pl-6" aria-current="{{ $active ? 'page' : false }}">
    {{ $slot }}
</a>