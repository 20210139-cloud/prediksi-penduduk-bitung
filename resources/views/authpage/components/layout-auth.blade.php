<x-head-auth><x-slot:title>{{ $title }}</x-slot:title></x-head-auth>
<body class="flex items-center justify-center h-screen bg-blue-600">
    <div class="w-full max-w-lg">
        <div class="p-8 bg-white shadow-xl rounded-tl-5xl rounded-br-5xl xs:rounded-xl">
            <div class="flex justify-center mb-6">
                <!-- Logo Placeholder -->
                <div class="w-16 h-16 bg-gray-400 rounded-full"></div>
            </div>
            <h2 class="mb-6 text-2xl font-bold text-center text-blue-600">{{ $page }}</h2>
            <x-error-auth></x-error-auth>{{-- Error Message --}}
            {{-- start form --}}
                {{ $slot }}
            {{-- form end --}}
        </div>
    </div>
</body>
</html>
