<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>{{-- kirim data $title ke layout --}}
    
    {{-- main content --}}
    <main class="flex-grow w-full p-6">
        <h1 class="pb-6 text-3xl text-black">{{ $title }}</h1>

        <div class="mt-4 w-full bg-white p-5 text-xl">
            {!! $chart->container() !!}
            <!-- CDN untuk chart -->
            <script src="{{ $chart->cdn() }}"></script>
            {{ $chart->script() }}
        </div>
    </main>
    {{-- main content end --}}
    
</x-layout>