<aside class="relative hidden w-64 h-screen shadow-xl bg-sidebar sm:block">
    <div class="flex justify-center p-4">
        <span class="text-xl font-semibold text-white">Prediksi Penduduk</span>
    </div>
    {{-- navLink star --}}
    <nav class="pt-1 text-base font-semibold text-white">

        <x-sideLink href="{{ route('admin.view') }}" :active="request()->is('/')">
            <i class="fas fa-tachometer-alt w-10"></i>
            <span class="ml-3">Dashboard</span>
        </x-sideLink>
        @if (auth()->user()->isAdmin())
            <x-sideLink href="{{ route('user.view') }}" :active="request()->is('user')"><i class="fas fa-user"></i><span
                    class="ml-3">User</span></x-sideLink>
            <x-sideLink href="{{ route('penduduk.view') }}" :active="request()->is('penduduk')"><i class="fas fa-table"></i><span
                    class="ml-3">Dataset</span></x-sideLink>
        @endif
        <x-sideLink href="{{ route('estimasi.view') }}" :active="request()->is('estimasi')"><i class="fas fa-calendar"></i><span
                class="ml-3">Estimasi</span></x-sideLink>
        {{-- <x-sideLink href="{{ route('study.view') }}" :active="request()->is('estimasi')"><i class="fas fa-calendar"></i><span
                class="ml-3">Study</span></x-sideLink> --}}

    </nav>
    {{-- navLink end --}}
</aside>
