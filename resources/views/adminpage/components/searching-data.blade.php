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