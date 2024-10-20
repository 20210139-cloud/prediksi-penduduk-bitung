<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    <main class="flex-grow w-full p-6">
        <div class="flex flex-wrap">
            <div class="w-full pl-0 mt-6 lg:pl-2">
                <p class="flex items-center pb-6 text-xl">
                    <a href="{{ route('penduduk.view') }}" class="flex items-center justify-center w-10 h-10 rounded-full bg-slate-900 hover:bg-slate-700">
                        <i class="text-2xl text-white fas fa-angle-left"></i>
                    </a> 
                    <span class="ml-3 text-xl font-semibold">{{ $addTitle }}</span>
                </p>
                <div class="leading-loose">
                    <form action="{{ route('penduduk.edit', $penduduk->id) }}" method="POST" class="p-10 bg-white rounded shadow-xl" x-data="{
                        lakiLaki: '{{ $penduduk->x1_laki_laki }}',  // Mengisi nilai dari database
                        perempuan: '{{ $penduduk->x2_perempuan }}',  // Mengisi nilai dari database
                        get total() {
                            return parseInt(this.lakiLaki) + parseInt(this.perempuan);
                        }
                    }">
                    @csrf
                    <p class="pb-4 text-lg font-medium text-gray-800">{{ $formTitle }}</p>
                    
                    <div class="mt-4">
                        <label class="block text-sm text-gray-600" for="tahun">Tahun</label>
                        <input class="w-full px-2 py-2 text-gray-700 bg-gray-200 rounded" id="tahun" name="tahun" type="number" min="1900" max="2100" placeholder="Masukan Tahun" value="{{ $penduduk->tahun }}" aria-label="Tahun">
                        @error('tahun')
                        <div class="flex flex-row items-center mt-1">
                            <p class="error-icon"><span>!</span></p>
                            <p class="ml-1 text-sm font-medium text-red-500">{{ $message }}</p>
                        </div>
                        @enderror
                    </div>
                
                    <div class="mt-4">
                        <label class="block text-sm text-gray-600" for="x1_laki_laki">Jumlah Laki-Laki</label>
                        <input class="w-full px-2 py-2 text-gray-700 bg-gray-200 rounded" id="x1_laki_laki" name="x1_laki_laki" type="number" placeholder="Masukan Jumlah Laki-Laki" x-model="lakiLaki" value="{{ $penduduk->x1_laki_laki }}" aria-label="Laki-Laki">
                        @error('x1_laki_laki')
                        <div class="flex flex-row items-center mt-1">
                            <p class="error-icon"><span>!</span></p>
                            <p class="ml-1 text-sm font-medium text-red-500">{{ $message }}</p>
                        </div>
                        @enderror
                    </div>
                
                    <div class="mt-4">
                        <label class="block text-sm text-gray-600" for="x2_perempuan">Jumlah Perempuan</label>
                        <input class="w-full px-2 py-2 text-gray-700 bg-gray-200 rounded" id="x2_perempuan" name="x2_perempuan" type="number" placeholder="Masukan Jumlah Perempuan" x-model="perempuan" value="{{ $penduduk->x2_perempuan }}" aria-label="Perempuan">
                        @error('x2_perempuan')
                        <div class="flex flex-row items-center mt-1">
                            <p class="error-icon"><span>!</span></p>
                            <p class="ml-1 text-sm font-medium text-red-500">{{ $message }}</p>
                        </div>
                        @enderror
                    </div>
                
                    <div class="mt-4">
                        <label class="block text-sm text-gray-600" for="y_jumlah_penduduk">Total Penduduk</label>
                        <input class="w-full px-2 py-2 bg-gray-400 rounded text-slate-200 placeholder:text-slate-600" id="y_jumlah_penduduk" placeholder="Total Penduduk" name="y_jumlah_penduduk" type="number"  x-bind:value="total" value="{{ $penduduk->y_jumlah_penduduk }}" readonly aria-label="Total Penduduk">
                        @error('y_jumlah_penduduk')
                        <div class="flex flex-row items-center mt-1">
                            <p class="error-icon"><span>!</span></p>
                            <p class="ml-1 text-sm font-medium text-red-500">{{ $message }}</p>
                        </div>
                        @enderror
                    </div>
                
                    <div class="mt-6">
                        <button class="px-4 py-1 font-light tracking-wider text-white bg-gray-900 rounded hover:bg-slate-700" type="submit">UPDATE</button>
                    </div>
                </form>
                
                </div>
            </div>
        </div>
    </main>
</x-layout>