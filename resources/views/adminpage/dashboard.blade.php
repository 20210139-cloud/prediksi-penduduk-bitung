<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>{{-- kirim data $title ke layout --}}
    
    {{-- main content --}}
    <main class="flex-grow w-full p-6">
        <h1 class="pb-6 text-3xl text-black">Dashboard</h1>

        <div class="flex flex-wrap mt-6">
            <div class="w-full pr-0 lg:w-1/2 lg:pr-2">
                <p class="flex items-center pb-3 text-xl">
                    <i class="mr-3 fas fa-plus"></i> Monthly Reports
                </p>
                <div class="p-6 bg-white">
                    <canvas id="chartOne" width="400" height="200"></canvas>
                </div>
            </div>
            <div class="w-full pl-0 mt-12 lg:w-1/2 lg:pl-2 lg:mt-0">
                <p class="flex items-center pb-3 text-xl">
                    <i class="mr-3 fas fa-check"></i> Resolved Reports
                </p>
                <div class="p-6 bg-white">
                    <canvas id="chartTwo" width="400" height="200"></canvas>
                </div>
            </div>
        </div>
    </main>
    {{-- main content end --}}
    
</x-layout>