<aside class="relative hidden w-64 h-screen shadow-xl bg-sidebar sm:block">
    <div class="flex justify-center p-4">
        <span class="text-xl font-semibold text-white">LOGO</span>
    </div>
    {{-- navLink star --}}
    <nav class="pt-1 text-base font-semibold text-white">
        <x-sideLink href="{{ route('admin.view') }}" :active="request()->is('/')"><i
                class="mr-3 fas fa-tachometer-alt"></i>Dashboard</x-sideLink>
        @if (auth()->user()->isAdmin())
            <x-sideLink href="{{ route('user.view') }}" :active="request()->is('user')"><i
                    class="mr-3 fas fa-user"></i>User</x-sideLink>
            <x-sideLink href="{{ route('penduduk.view') }}" :active="request()->is('penduduk')"><i
                    class="mr-3 fas fa-users"></i>Penduduk</x-sideLink>
        @endif
        <x-sideLink href="{{ route('estimasi.view') }}" :active="request()->is('estimasi')"><i
                class="mr-3 fas fa-calendar"></i>Estimasi</x-sideLink>
    </nav>
    {{-- navLink end --}}
</aside>
