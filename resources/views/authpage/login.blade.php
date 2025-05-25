<x-layout-auth>
    <x-slot:title>{{ $title }}</x-slot:title>
    <x-slot:page>{{ $page }}</x-slot:page>
    <form action="{{ route('login') }}" method="POST">
        @csrf
        <div class="mb-4">
            <input type="email" id="email" name="email" placeholder="Email"
                class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600"
                value="{{ old('email') }}">
            @error('email')
                <div class="flex flex-row items-center mt-1 ml-2">
                    <p class="error-icon"><span>!</span></p>
                    <p class="ml-1 text-sm font-medium text-red-500">{{ $message }}</p>
                </div>
            @enderror
        </div>
        <div class="mb-6">
            <input type="password" id="password" name="password" placeholder="Password"
                class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600"
                value="{{ old('password') }}">
            @error('password')
                <div class="flex flex-row items-center mt-1 ml-2">
                    <p class="error-icon"><span>!</span></p>
                    <p class="ml-1 text-sm font-medium text-red-500">{{ $message }}</p>
                </div>
            @enderror
        </div>

        <button type="submit"
            class="w-full py-2 text-white transition bg-blue-600 rounded-lg hover:bg-blue-800">Login</button>

        <p class="mt-4 text-center text-gray-600">
            Don't have any account?
            <a href="{{ route('sign.up') }}" class="text-indigo-500 hover:underline">Sign Up</a>
        </p>
    </form>
</x-layout-auth>
