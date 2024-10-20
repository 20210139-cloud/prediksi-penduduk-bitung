@if (session('success'))
    <div x-data="{open: true}">
        <div x-show="open" class="flex flex-row items-center p-2 mr-4 bg-green-600/80 w-fit rounded-br-xl">
            <span class="mr-2 text-sm text-white sm:text-base">{{ session('success') }}</span>
            <button @click="open = false" class="text-black text-bold"><i class="mr-1 fa-solid fa-xmark text-md text-slate-100 hover:text-slate-700"></i></button>
        </div>
    </div>
@endif