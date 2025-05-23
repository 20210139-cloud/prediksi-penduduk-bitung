<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>{{-- kirim data $title ke layout --}}

    {{-- main content --}}
    <main class="flex-grow w-full p-6">
        <h1 class="pb-6 mb-5 text-3xl font-bold text-black">{{ $titlePage }}</h1>
        <form action="{{ route('estimasi.create') }}" method="POST">
            @csrf
            <div class="flex items-center justify-start w-full gap-5">
                {{-- Input Tahun Awal --}}
                <div class="w-1/3">
                    <label class="block text-sm text-gray-600 " for="tahun_awal">Tahun Awal</label>
                    <select class="w-full px-4 py-3 text-gray-700 bg-white rounded" name="tahun_awal" id="tahun_awal">
                        <option value="">Pilih Tahun Awal</option>
                    </select>
                    @error('tahun_awal')
                        <x-error-validation>{{ $message }}</x-error-validation>
                    @enderror
                </div>

                {{-- Input Tahun Akhir --}}
                <div class="w-1/3">
                    <label class="block text-sm text-gray-600 " for="tahun_akhir">Tahun Akhir</label>
                    <select class="w-full px-4 py-3 text-gray-700 bg-white rounded" name="tahun_akhir" id="tahun_akhir">
                        <option value="">Pilih Tahun Akhir</option>
                    </select>
                    @error('tahun_akhir')
                        <x-error-validation>{{ $message }}</x-error-validation>
                    @enderror
                </div>
            </div>

            {{-- Button Submit --}}
            <div class="inline-block mt-6 mr-6">
                <button
                    class="px-4 py-1 text-sm font-light tracking-wider text-white bg-gray-900 rounded sm:text-base hover:bg-slate-700"
                    type="submit">PREDIKSI</button>
            </div>
            {{-- Button Reset --}}
            <div class="inline-block mt-6">
                <a href="{{ route('reset.estimasi') }}"
                    class="text-sm sm:text-base px-5 py-[7px] font-light tracking-wider text-white bg-gray-900 rounded hover:bg-slate-700">RESET</a>
            </div>
        </form>

        <div class="w-full mt-10">
            <div class="flex flex-row items-center justify-end">
                {{-- star success or error message --}}
                <x-success-message></x-success-message>
                <x-error-message></x-error-message>
                {{-- end success or error message --}}
            </div>
            <h1 class="pb-6 text-lg text-black text-start">{{ $titleTable }}</h1>
            <div class="overflow-auto bg-white">
                <table class="min-w-full leading-normal">

                    <thead>
                        <tr>
                            @foreach ($columns as $colum)
                                <th
                                    class="px-5 py-3 text-xs font-semibold tracking-wider text-left text-gray-600 uppercase bg-gray-100 border-b-2 border-gray-200">
                                    {{ $colum }}
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @if (session('hasil_estimasi.data'))
                            @foreach (session('hasil_estimasi.data') as $estimasi)
                                <tr>
                                    <td class="px-5 py-5 text-sm bg-white border-b border-gray-200">
                                        <div class="flex items-center">
                                            <p class="text-gray-900 whitespace-no-wrap">
                                                {{ $estimasi['tahun'] }}
                                            </p>
                                        </div>
                                    </td>
                                    <td class="px-5 py-5 text-sm bg-white border-b border-gray-200">
                                        <p class="text-gray-900 whitespace-no-wrap">
                                            {{ $estimasi['prediksi_laki_laki'] }}
                                        </p>
                                    </td>
                                    <td class="px-5 py-5 text-sm bg-white border-b border-gray-200">
                                        <p class="text-gray-900 whitespace-no-wrap">
                                            {{ $estimasi['prediksi_perempuan'] }}
                                        </p>
                                    </td>
                                    <td class="px-5 py-5 text-sm bg-white border-b border-gray-200">
                                        <p class="text-gray-900 whitespace-no-wrap">
                                            {{ $estimasi['prediksi_laki_laki'] + $estimasi['prediksi_perempuan'] }}
                                        </p>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="4"
                                    class="px-5 py-5 text-sm text-center bg-white border-b border-gray-200">
                                    Tidak ada hasil estimasi yang tersedia.
                                </td>
                            </tr>
                        @endif
                    </tbody>

                </table>
            </div>
            <hr class="my-10 border-t-2 border-gray-00">
            {{-- Chart Bar  --}}
            <div class="w-full mt-10">
                @if (session('hasil_estimasi.data'))
                    {!! $chart->container() !!}
                    <!-- CDN untuk chart -->
                    <script src="{{ $chart->cdn() }}"></script>
                    {{ $chart->script() }}
                @endif
            </div>
            {{-- Chart Bar  --}}
        </div>
    </main>
    {{-- main content end --}}
</x-layout>
