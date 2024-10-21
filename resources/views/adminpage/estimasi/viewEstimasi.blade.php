<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>{{-- kirim data $title ke layout --}}
    
    {{-- main content --}}
    <main class="flex-grow w-full p-6">
        <h1 class="pb-6 text-3xl text-black font-bold mb-5">{{ $titlePage }}</h1>
            <form action="" method="POST">
                <div class="w-full flex items-center justify-start gap-5">
                    {{-- Input Tahun Awal --}}
                    <div class="w-1/3">
                        <label class=" block text-sm text-gray-600" for="tahun_awal">Tahun Awal</label>
                        <select class="w-full px-4 py-3 text-gray-700 bg-white rounded" name="tahun_awal" id="tahun_awal">
                            <option value="">Pilih Tahun Awal</option>
                            <option value="">2020</option>
                            <option value="">2021</option>
                            <option value="">2022</option>
                        </select>
                        @error('tahun_awal')
                        <x-error-validation>{{ $message }}</x-error-validation>
                        @enderror
                    </div>

                    {{-- Input Tahun Akhir --}}
                    <div class="w-1/3">
                        <label class=" block text-sm text-gray-600" for="tahun_akhir">Tahun Akhir</label>
                        <select class="w-full px-4 py-3 text-gray-700 bg-white rounded" name="tahun_akhir" id="tahun_akhir">
                            <option value="">Pilih Tahun Akhir</option>
                            <option value="">2020</option>
                            <option value="">2021</option>
                            <option value="">2022</option>
                        </select>
                        @error('tahun_akhir')
                        <x-error-validation>{{ $message }}</x-error-validation>
                        @enderror
                    </div>
                </div>
                {{-- Button Submit --}}
                <div class="mt-6 inline-block mr-6">
                    <button class="text-sm sm:text-base px-4 py-1 font-light tracking-wider text-white bg-gray-900 rounded hover:bg-slate-700" type="submit">ESTIMASI</button>
                </div>
                {{-- Button Reset --}}
                <div class="mt-6 inline-block">
                    <button class="text-sm sm:text-base px-4 py-1 font-light tracking-wider text-white bg-gray-900 rounded hover:bg-slate-700" type="reset">RESET</button>
                </div>
            </form>

        <div class="w-full mt-10">
            <div class="flex flex-row items-center justify-between">

                {{-- star success message --}}
                {{-- <x-success-message></x-success-message> --}}
                {{-- end success message --}}

            </div>
            <h1 class="pb-6 text-lg text-black text-start">{{ $titleTable }}</h1>
            <div class="overflow-auto bg-white">
                <table class="min-w-full leading-normal">
                    <thead>
                        <tr>
                            @foreach ($columns as $colum)
                            <th class="px-5 py-3 text-xs font-semibold tracking-wider text-left text-gray-600 uppercase bg-gray-100 border-b-2 border-gray-200">
                                {{ $colum }}
                            </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        {{-- @if ($estimasi->isEmpty()) --}}
                        {{-- <tr>
                            <td colspan="6" class="px-5 py-5 text-sm text-center bg-white border-b border-gray-200">
                                <p class="text-gray-900">Data tidak ditemukan.</p>
                            </td>
                        </tr> --}}
                        {{-- @else --}}
                        {{-- @foreach ($penduduk as $value) --}}
                        <tr class="">
                            <td class="px-5 py-5 text-sm bg-white border-b border-gray-200">
                                <div class="flex items-center">
                                    <div class="">
                                        <p class="text-gray-900 whitespace-no-wrap">
                                            {{-- {{ $value->tahun }} --}}
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-5 text-sm bg-white border-b border-gray-200">
                                <p class="text-gray-900 whitespace-no-wrap">
                                    {{-- {{ $value->x1_laki_laki }} --}}
                                </p>
                            </td>
                            <td class="px-5 py-5 text-sm bg-white border-b border-gray-200">
                                <p class="text-gray-900 whitespace-no-wrap">
                                    {{-- {{ $value->x2_perempuan }} --}}
                                </p>
                            </td>
                            <td class="px-5 py-5 text-sm bg-white border-b border-gray-200">
                                <p class="text-gray-900 whitespace-no-wrap">
                                    {{-- {{ $value->y_jumlah_penduduk }} --}}
                                </p>
                            </td>
                            <td class="px-5 py-5 text-sm bg-white border-b border-gray-200">
                                <p class="text-gray-900 whitespace-no-wrap">
                                    {{-- {{ $value->created_at->diffForHumans() }} --}}
                                </p>
                            </td>
                        </tr>
                        {{-- @endforeach --}}
                        {{-- @endif --}}
                    </tbody>
                </table>
                <!-- Pagination Links -->
                {{-- <div class="p-4 mt-4">
                    {{ $penduduk->links() }}
                </div> --}}
            </div>
        </div>
    </main>
    {{-- main content end --}}
</x-layout>