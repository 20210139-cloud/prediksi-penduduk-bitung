@props(['active' => false])
<a {{ $attributes }} class="{{ $active ? 'active-nav-link nav-item' : 'text-white'}} flex items-center py-2 pl-4 text-white" aria-current="{{ $active ? 'page' : false }}">
    {{ $slot }}
</a>
