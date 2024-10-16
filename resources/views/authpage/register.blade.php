<x-layout-auth>
    <x-slot:title>{{ $title }}</x-slot:title>
    <x-slot:page>{{ $page }}</x-slot:page>
    <form action="{{ route('register') }}" method="POST">
        @csrf
        <div class="mb-4">
            <input type="email" id="email" name="email" placeholder="Email" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600" value="{{ old('email') }}">
            @error('email')
            <div class="flex flex-row items-center mt-1 ml-2">
                <p class="error-icon"><span>!</span></p>
                <p class="ml-1 text-sm font-medium text-red-500">{{ $message }}</p>
            </div>
            @enderror
        </div>
        <div class="flex flex-col justify-between md:flex-row">
            <div class="mb-4">
                <input type="text" id="first_name" name="first_name" placeholder="First Name" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600" value="{{ old('first_name') }}">
                @error('first_name')
                <div class="flex flex-row items-center mt-1 ml-2">
                    <p class="error-icon"><span>!</span></p>
                    <p class="ml-1 text-sm font-medium text-red-500">{{ $message }}</p>
                </div>
                @enderror
            </div>
            <div class="mb-4">
                <input type="text" id="last_name" name="last_name" placeholder="Last Name" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600" value="{{ old('last_name') }}">
                @error('last_name')
                <div class="flex flex-row items-center mt-1 ml-2">
                    <p class="error-icon"><span>!</span></p>
                    <p class="ml-1 text-sm font-medium text-red-500">{{ $message }}</p>
                </div>
                @enderror
            </div>
        </div>
        
        <div class="flex flex-col justify-between md:flex-row"> 
            <div class="mb-4">
                <input type="password" id="password" name="password" placeholder="Password" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600">
                @error('password')
                <div class="flex flex-row items-center mt-1 ml-2">
                    <p class="error-icon"><span>!</span></p>
                    <p class="ml-1 text-sm font-medium text-red-500">{{ $message }}</p>
                </div>
                @enderror
            </div>
            
            <div class="mb-6">
                <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Confirm Password" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600">
                @error('password_confirmation')
                <div class="flex flex-row items-center mt-1 ml-2">
                    <p class="error-icon"><span>!</span></p>
                    <p class="ml-1 text-sm font-medium text-red-500">{{ $message }}</p>
                </div>
                @enderror
            </div>
        </div>
        <button type="submit" class="w-full py-2 text-white transition bg-blue-600 rounded-lg hover:bg-blue-800">Sign Up</button>

        <p class="mt-4 text-center text-gray-600">
            Already have any account? 
            <a href="{{ route('sign.in') }}" class="text-indigo-500 hover:underline">Sign In</a>
        </p>
    </form>
</x-layout-auth>
