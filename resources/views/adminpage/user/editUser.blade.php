<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    <main class="w-full flex-grow p-6">
        <div class="flex flex-wrap">
            <div class="w-full mt-6 pl-0 lg:pl-2">
                <p class="text-xl pb-6 flex items-center">
                    <a href="{{ route('user.view') }}" class="bg-slate-900 hover:bg-slate-700 rounded-full w-10 h-10 flex items-center justify-center">
                        <i class="fas fa-angle-left text-white text-2xl"></i>
                    </a> 
                    <span class="text-xl font-semibold ml-3">{{ $addTitle }}</span>
                </p>
                <div class="leading-loose">
                    <form action="{{ route('user.update', $user->id) }}" method="POST" class="p-10 bg-white rounded shadow-xl">
                        @csrf
                        <p class="text-lg text-gray-800 font-medium pb-4">{{ $formTitle }}</p>
                        <div class="mt-2">
                            <label class="block text-sm text-gray-600" for="email">Email</label>
                            <input class="w-full px-5  py-4 text-gray-700 bg-gray-200 rounded" id="email" name="email" type="text" placeholder="Your Email" value="{{ $user->email }}" aria-label="Email">
                            @error('email')
                            <div class="flex flex-row mt-1 items-center">
                                <p class="error-icon"><span>!</span></p>
                                <p class="ml-1 text-sm font-medium text-red-500">{{ $message }}</p>
                            </div>
                            @enderror
                        </div>
                        <div class="inline-block mt-2 w-1/2 pr-1">
                            <label class="block text-sm text-gray-600" for="first_name">First Name</label>
                            <input class="w-full px-2 py-2 text-gray-700 bg-gray-200 rounded" id="first_name" name="first_name" type="text" placeholder="First Name" value="{{ $first_name }}" aria-label="FirstName">
                            @error('first_name')
                            <div class="flex flex-row mt-1 items-center">
                                <p class="error-icon"><span>!</span></p>
                                <p class="ml-1 text-sm font-medium text-red-500">{{ $message }}</p>
                            </div>
                            @enderror
                        </div>
                        <div class="inline-block mt-2 -mx-1 pl-1 w-1/2">
                            <label class="block text-sm text-gray-600" for="last_name">Last Name</label>
                            <input class="w-full px-2 py-2 text-gray-700 bg-gray-200 rounded" id="last_name"  name="last_name" type="text" placeholder="Last Name" value="{{ $last_name }}" aria-label="LastName">
                            @error('last_name')
                            <div class="flex flex-row mt-1 items-center">
                                <p class="error-icon"><span>!</span></p>
                                <p class="ml-1 text-sm font-medium text-red-500">{{ $message }}</p>
                            </div>
                            @enderror
                        </div>
                        <div class="mt-2">
                            <label class="text-sm block text-gray-600" for="password">New Password</label>
                            <input class="w-full px-2 py-2 text-gray-700 bg-gray-200 rounded" id="password" name="password" type="password" placeholder="New Password" aria-label="Password"> 
                            @error('password')
                            <div class="flex flex-row mt-1 items-center">
                                <p class="error-icon"><span>!</span></p>
                                <p class="ml-1 text-sm font-medium text-red-500">{{ $message }}</p>
                            </div>
                            @enderror
                        </div>
                        <div class="mt-2">
                            <label class=" block text-sm text-gray-600" for="role">Role</label>
                            <select class="w-full px-2 py-3 text-gray-700 bg-gray-200 rounded" name="role" id="role">
                                <option value="">--Choice Role--</option>
                                <option {{ $user->role == 'admin' ? 'selected' : '' }} value="admin">Admin</option>
                                <option {{ $user->role == 'user' ? 'selected' : '' }} value="user">User</option>
                            </select>
                            @error('role')
                            <div class="flex flex-row mt-1 items-center">
                                <p class="error-icon"><span>!</span></p>
                                <p class="ml-1 text-sm font-medium text-red-500">{{ $message }}</p>
                            </div>
                            @enderror
                        </div>
                        <div class="mt-6">
                            <button class="px-4 py-1 text-white font-light tracking-wider bg-gray-900 hover:bg-slate-700 rounded" type="submit">UPDATE</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>
</x-layout>