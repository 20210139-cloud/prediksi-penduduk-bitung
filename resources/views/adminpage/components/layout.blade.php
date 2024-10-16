{{-- Head --}}
<x-head><x-slot:title>{{ $title }}</x-slot:title></x-head>
    {{-- sidebar --}}
    <x-sidebar></x-sidebar>
    <div class="flex flex-col w-full h-screen overflow-y-hidden">
        {{-- header --}}
        <x-header></x-header>

        <div class="flex flex-col w-full overflow-x-hidden border-t">
            {{-- main content --}}
            {{ $slot }}
            
{{-- Footer --}}
<x-footer></x-footer>