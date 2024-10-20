<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>{{-- kirim data $title ke layout --}}
    
    {{-- main content --}}
    <main class="flex-grow w-full p-6">
        <div class="flex flex-col items-center justify-between xs:flex-row">
            <h1 class="pb-6 text-3xl text-black">{{ $titleTable }}</h1>
            {{-- Button Search Start--}}
            <form id="search">
                <div class="relative flex justify-between bg-white w-[95%] 
                    xl:w-72 h-9 border-2 border-slate-800 outline-slate-900 rounded-xl px-3 py-1 hover:ring-1 hover:ring-slate-800">
                    <input name="search"
                        class="h-full w-[95%] bg-transparent placeholder:text-slate-900 focus:outline-none"
                        type="search" placeholder="cari berdasarkan tahun" value="{{ old('search') }}">
                    <button type="submit" class="absolute flex items-center right-1 group">
                        <i
                            class="text-sm fa-solid fa-magnifying-glass text-slate-900 group-hover:text-white group-hover:bg-slate-900 group-hover:rounded-lg p-1.5"></i>
                    </button>
                </div>
            </form>
            {{-- Button Search End--}}
        </div>
        <div class="w-full">
            <div class="flex flex-row items-center justify-between">
                <div class="flex flex-row items-center justify-between gap-3">
                    <a href="{{ route('penduduk.store') }}" class="flex items-center gap-1 pb-3 text-xl">
                        <div class="flex flex-row justify-center w-10 p-2 text-sm font-semibold text-white sm:text-base sm:w-fit rounded-xl sm:rounded-lg bg-slate-800 hover:bg-green-600 group">
                            <div class="flex flex-row items-center justify-between">
                                <i class="text-sm text-white fa-solid fa-user-plus"></i>
                                <span class="hidden ml-2 text-sm sm:block">{{ $addTitle }}</span>
                            </div>
                        </div>
                    </a>
                    <a href="{{ route('penduduk.import.view') }}" class="flex items-center gap-1 pb-3 text-xl">
                        <div class="flex flex-row justify-center p-2 text-sm font-semibold text-white sm:text-base sm:w-fit rounded-xl sm:rounded-lg bg-slate-800 hover:bg-green-600 group">
                                <div class="flex flex-row items-center justify-between">
                                    <span class="hidden text-sm sm:block">Import from Excel</span>
                                </div>
                        </div>
                    </a>
                    <a href="{{ route('penduduk.export') }}" class="flex items-center gap-1 pb-3 text-xl">
                        <div class="flex flex-row justify-center p-2 text-sm font-semibold text-white sm:text-base sm:w-fit rounded-xl sm:rounded-lg bg-slate-800 hover:bg-green-600 group">
                            <div class="flex flex-row items-center justify-between">
                                <span class="hidden text-sm sm:block">Export to Excel</span>
                            </div>
                        </div>
                    </a>
                </div>
                @if (session('success') || session('errors'))
                <div x-data="{open: true}">
                    <div x-show="open" class="flex flex-row items-center p-2 mr-4 bg-green-600/80 w-fit rounded-br-xl">
                        <span class="mr-2 text-sm text-white sm:text-base">{{ session('success') }}</span>
                        <button @click="open = false" class="text-black text-bold"><i class="mr-1 fa-solid fa-xmark text-md text-slate-100 hover:text-slate-700"></i></button>
                    </div>
                </div>
                @endif
            </div>
            <div class="overflow-auto bg-white">
                <table class="min-w-full leading-normal">
                    <thead>
                        <tr>
                            {{-- @foreach ($columns as $colum) --}}
                            <th class="px-5 py-3 text-xs font-semibold tracking-wider text-left text-gray-600 uppercase bg-gray-100 border-b-2 border-gray-200">
                                {{-- {{ $colum }} --}}Tahun
                            </th>
                            <th class="px-5 py-3 text-xs font-semibold tracking-wider text-left text-gray-600 uppercase bg-gray-100 border-b-2 border-gray-200">
                                {{-- {{ $colum }} --}}Laki-Laki
                            </th>
                            <th class="px-5 py-3 text-xs font-semibold tracking-wider text-left text-gray-600 uppercase bg-gray-100 border-b-2 border-gray-200">
                                {{-- {{ $colum }} --}}Perempuan
                            </th>
                            <th class="px-5 py-3 text-xs font-semibold tracking-wider text-left text-gray-600 uppercase bg-gray-100 border-b-2 border-gray-200">
                                {{-- {{ $colum }} --}}Total
                            </th>
                            <th class="px-5 py-3 text-xs font-semibold tracking-wider text-left text-gray-600 uppercase bg-gray-100 border-b-2 border-gray-200">
                                {{-- {{ $colum }} --}}Created_at
                            </th>
                            {{-- @endforeach --}}
                            <th class="px-5 py-3 text-xs font-semibold tracking-wider text-center text-gray-600 uppercase bg-gray-100 border-b-2 border-gray-200">
                                Action
                            </th>
                        </tr>
                    </thead>
                    <tbody id="result-penduduk">
                        @if ($penduduk->isEmpty())
                        <tr>
                            <td colspan="6" class="px-5 py-5 text-sm text-center bg-white border-b border-gray-200">
                                <p class="text-gray-900">Data tidak ditemukan.</p>
                            </td>
                        </tr>
                        @else
                        @foreach ($penduduk as $value)
                        <tr class="">
                            <td class="px-5 py-5 text-sm bg-white border-b border-gray-200">
                                <div class="flex items-center">
                                    <div class="">
                                        <p class="text-gray-900 whitespace-no-wrap">
                                            {{ $value->tahun }}
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-5 text-sm bg-white border-b border-gray-200">
                                <p class="text-gray-900 whitespace-no-wrap">{{ $value->x1_laki_laki }}</p>
                            </td>
                            <td class="px-5 py-5 text-sm bg-white border-b border-gray-200">
                                <p class="text-gray-900 whitespace-no-wrap">{{ $value->x2_perempuan }}</p>
                            </td>
                            <td class="px-5 py-5 text-sm bg-white border-b border-gray-200">
                                <p class="text-gray-900 whitespace-no-wrap">{{ $value->y_jumlah_penduduk }}</p>
                            </td>
                            <td class="px-5 py-5 text-sm bg-white border-b border-gray-200">
                                <p class="text-gray-900 whitespace-no-wrap">
                                    {{ $value->created_at->diffForHumans() }}
                                </p>
                            </td>
                            <td class="flex justify-center gap-2 px-5 py-5 text-sm bg-white border-b border-gray-200">
                                <a href="{{ route('penduduk.edit', ['id' => $value->id]) }}">
                                    <span class="relative inline-block px-3 py-1 font-semibold leading-tight text-green-900 group">
                                        <i class="text-xl fa-solid fa-user-pen text-slate-900 group-hover:text-blue-600"></i>
                                    </span>
                                </a>
                                <a href="{{ route('delete.penduduk', ['id' => $value->id]) }}" 
                                    x-data 
                                    @click.prevent="if (confirm('Are you sure you want to delete this Data?')) { window.location.href = $el.href }">
                                    <span class="relative inline-block px-3 py-1 font-semibold leading-tight text-red-900 group">
                                        <i class="text-xl fa-solid fa-trash-can text-slate-900 group-hover:text-red-600"></i>
                                    </span>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                        @endif
                    </tbody>
                </table>
                <!-- Pagination Links -->
                <div class="p-4 mt-4">
                    {{ $penduduk->links() }}
                </div>
            </div>
        </div>
    </main>
    {{-- main content end --}}
</x-layout>