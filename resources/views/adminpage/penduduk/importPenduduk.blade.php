<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    <main class="flex-grow w-full p-6">
        <div class="flex flex-wrap">
            <div class="w-full pl-0 mt-6 lg:pl-2">
                <p class="flex items-center pb-6 text-xl">
                    <a href="{{ route('user.view') }}" class="flex items-center justify-center w-10 h-10 rounded-full bg-slate-900 hover:bg-slate-700">
                        <i class="text-2xl text-white fas fa-angle-left"></i>
                    </a> 
                    <span class="ml-3 text-xl font-semibold">{{ $addTitle }}</span>
                </p>
                <div class="leading-loose">
                    <form action="{{ route('penduduk.import') }}" method="POST" enctype="multipart/form-data" class="p-10 bg-white rounded shadow-xl">
                        @csrf
                        <p class="pb-4 text-lg font-medium text-gray-800">{{ $formTitle }}</p>
                        <div class="mt-2">
                            <label class="block mb-3 text-base text-gray-600" for="file">Import Excel Data Penduduk</label>
                            <input class="w-full px-5 py-4 text-gray-700 bg-gray-200 rounded" id="file" name="file" type="file" value="{{ old('file') }}" aria-label="file">
                            @error('file')
                            <div class="flex flex-row items-center mt-1">
                                <p class="error-icon"><span>!</span></p>
                                <p class="ml-1 text-sm font-medium text-red-500">{{ $message }}</p>
                            </div>
                            @enderror
                        </div>
                        <div class="mt-6">
                            <button class="px-4 py-1 font-light tracking-wider text-white bg-gray-900 rounded hover:bg-slate-700" type="submit">IMPORT</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>
</x-layout>