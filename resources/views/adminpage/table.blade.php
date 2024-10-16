<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>{{-- kirim data $title ke layout --}}
    
    {{-- main content --}}
    <main class="flex-grow w-full p-6">
        <h1 class="pb-6 text-3xl text-black">Tables</h1>

        <div class="w-full mt-6">
            <p class="flex items-center pb-3 text-xl">
                <i class="mr-3 fas fa-list"></i> Table Example
            </p>
            <div class="overflow-auto bg-white">
                <table class="min-w-full bg-white">
                    <thead class="text-white bg-gray-800">
                        <tr>
                            <th class="w-1/3 px-4 py-3 text-sm font-semibold text-left uppercase">Name</th>
                            <th class="w-1/3 px-4 py-3 text-sm font-semibold text-left uppercase">Last name</th>
                            <th class="px-4 py-3 text-sm font-semibold text-left uppercase">Phone</th>
                            <th class="px-4 py-3 text-sm font-semibold text-left uppercase">Email</td>
                        </tr>
                    </thead>
                    <tbody class="text-gray-700">
                        <tr>
                            <td class="w-1/3 px-4 py-3 text-left">Lian</td>
                            <td class="w-1/3 px-4 py-3 text-left">Smith</td>
                            <td class="px-4 py-3 text-left"><a class="hover:text-blue-500" href="tel:622322662">622322662</a></td>
                            <td class="px-4 py-3 text-left"><a class="hover:text-blue-500" href="mailto:jonsmith@mail.com">jonsmith@mail.com</a></td>
                        </tr>
                        <tr class="bg-gray-200">
                            <td class="w-1/3 px-4 py-3 text-left">Emma</td>
                            <td class="w-1/3 px-4 py-3 text-left">Johnson</td>
                            <td class="px-4 py-3 text-left"><a class="hover:text-blue-500" href="tel:622322662">622322662</a></td>
                            <td class="px-4 py-3 text-left"><a class="hover:text-blue-500" href="mailto:jonsmith@mail.com">jonsmith@mail.com</a></td>
                        </tr>
                        <tr>
                            <td class="w-1/3 px-4 py-3 text-left">Oliver</td>
                            <td class="w-1/3 px-4 py-3 text-left">Williams</td>
                            <td class="px-4 py-3 text-left"><a class="hover:text-blue-500" href="tel:622322662">622322662</a></td>
                            <td class="px-4 py-3 text-left"><a class="hover:text-blue-500" href="mailto:jonsmith@mail.com">jonsmith@mail.com</a></td>
                        </tr>
                        <tr class="bg-gray-200">
                            <td class="w-1/3 px-4 py-3 text-left">Isabella</td>
                            <td class="w-1/3 px-4 py-3 text-left">Brown</td>
                            <td class="px-4 py-3 text-left"><a class="hover:text-blue-500" href="tel:622322662">622322662</a></td>
                            <td class="px-4 py-3 text-left"><a class="hover:text-blue-500" href="mailto:jonsmith@mail.com">jonsmith@mail.com</a></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <p class="pt-3 text-gray-600">
                Source: <a class="underline" href="https://tailwindcomponents.com/component/striped-table">https://tailwindcomponents.com/component/striped-table</a>
            </p>
        </div>

        <div class="w-full mt-12">
            <p class="flex items-center pb-3 text-xl">
                <i class="mr-3 fas fa-list"></i> Table Example
            </p>
            <div class="overflow-auto bg-white">
                <table class="w-full text-left border-collapse"> <!--Border collapse doesn't work on this site yet but it's available in newer tailwind versions -->
                    <thead>
                        <tr>
                            <th class="px-6 py-4 text-sm font-bold uppercase border-b bg-grey-lightest text-grey-dark border-grey-light">Name</th>
                            <th class="px-6 py-4 text-sm font-bold uppercase border-b bg-grey-lightest text-grey-dark border-grey-light">Last Name</th>
                            <th class="px-6 py-4 text-sm font-bold uppercase border-b bg-grey-lightest text-grey-dark border-grey-light">Phone</th>
                            <th class="px-6 py-4 text-sm font-bold uppercase border-b bg-grey-lightest text-grey-dark border-grey-light">Email</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="hover:bg-grey-lighter">
                            <td class="px-6 py-4 border-b border-grey-light">Lian</td>
                            <td class="px-6 py-4 border-b border-grey-light">Smith</td>
                            <td class="px-6 py-4 border-b border-grey-light">622322662</td>
                            <td class="px-6 py-4 border-b border-grey-light">jonsmith@mail.com</td>
                        </tr>
                        <tr class="hover:bg-grey-lighter">
                            <td class="px-6 py-4 border-b border-grey-light">Lian</td>
                            <td class="px-6 py-4 border-b border-grey-light">Smith</td>
                            <td class="px-6 py-4 border-b border-grey-light">622322662</td>
                            <td class="px-6 py-4 border-b border-grey-light">jonsmith@mail.com</td>
                        </tr>
                        <tr class="hover:bg-grey-lighter">
                            <td class="px-6 py-4 border-b border-grey-light">Lian</td>
                            <td class="px-6 py-4 border-b border-grey-light">Smith</td>
                            <td class="px-6 py-4 border-b border-grey-light">622322662</td>
                            <td class="px-6 py-4 border-b border-grey-light">jonsmith@mail.com</td>
                        </tr>
                        <tr class="hover:bg-grey-lighter">
                            <td class="px-6 py-4 border-b border-grey-light">Lian</td>
                            <td class="px-6 py-4 border-b border-grey-light">Smith</td>
                            <td class="px-6 py-4 border-b border-grey-light">622322662</td>
                            <td class="px-6 py-4 border-b border-grey-light">jonsmith@mail.com</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <p class="pt-3 text-gray-600">
                Source: <a class="underline" href="https://tailwindcomponents.com/component/table">https://tailwindcomponents.com/component/table</a>
            </p>
        </div>

        <div class="w-full mt-12">
            <p class="flex items-center pb-3 text-xl">
                <i class="mr-3 fas fa-list"></i> Table Example
            </p>
            <div class="overflow-auto bg-white">
                <table class="min-w-full leading-normal">
                    <thead>
                        <tr>
                            <th
                                class="px-5 py-3 text-xs font-semibold tracking-wider text-left text-gray-600 uppercase bg-gray-100 border-b-2 border-gray-200">
                                User
                            </th>
                            <th
                                class="px-5 py-3 text-xs font-semibold tracking-wider text-left text-gray-600 uppercase bg-gray-100 border-b-2 border-gray-200">
                                Rol
                            </th>
                            <th
                                class="px-5 py-3 text-xs font-semibold tracking-wider text-left text-gray-600 uppercase bg-gray-100 border-b-2 border-gray-200">
                                Created at
                            </th>
                            <th
                                class="px-5 py-3 text-xs font-semibold tracking-wider text-left text-gray-600 uppercase bg-gray-100 border-b-2 border-gray-200">
                                Status
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="px-5 py-5 text-sm bg-white border-b border-gray-200">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 w-10 h-10">
                                        <img class="w-full h-full rounded-full"
                                            src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2.2&w=160&h=160&q=80"
                                            alt="" />
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-gray-900 whitespace-no-wrap">
                                            Vera Carpenter
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-5 text-sm bg-white border-b border-gray-200">
                                <p class="text-gray-900 whitespace-no-wrap">Admin</p>
                            </td>
                            <td class="px-5 py-5 text-sm bg-white border-b border-gray-200">
                                <p class="text-gray-900 whitespace-no-wrap">
                                    Jan 21, 2020
                                </p>
                            </td>
                            <td class="px-5 py-5 text-sm bg-white border-b border-gray-200">
                                <span
                                    class="relative inline-block px-3 py-1 font-semibold leading-tight text-green-900">
                                    <span aria-hidden
                                        class="absolute inset-0 bg-green-200 rounded-full opacity-50"></span>
                                    <span class="relative">Activo</span>
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td class="px-5 py-5 text-sm bg-white border-b border-gray-200">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 w-10 h-10">
                                        <img class="w-full h-full rounded-full"
                                            src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2.2&w=160&h=160&q=80"
                                            alt="" />
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-gray-900 whitespace-no-wrap">
                                            Blake Bowman
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-5 text-sm bg-white border-b border-gray-200">
                                <p class="text-gray-900 whitespace-no-wrap">Editor</p>
                            </td>
                            <td class="px-5 py-5 text-sm bg-white border-b border-gray-200">
                                <p class="text-gray-900 whitespace-no-wrap">
                                    Jan 01, 2020
                                </p>
                            </td>
                            <td class="px-5 py-5 text-sm bg-white border-b border-gray-200">
                                <span
                                    class="relative inline-block px-3 py-1 font-semibold leading-tight text-green-900">
                                    <span aria-hidden
                                        class="absolute inset-0 bg-green-200 rounded-full opacity-50"></span>
                                    <span class="relative">Activo</span>
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td class="px-5 py-5 text-sm bg-white border-b border-gray-200">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 w-10 h-10">
                                        <img class="w-full h-full rounded-full"
                                            src="https://images.unsplash.com/photo-1540845511934-7721dd7adec3?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2.2&w=160&h=160&q=80"
                                            alt="" />
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-gray-900 whitespace-no-wrap">
                                            Dana Moore
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-5 text-sm bg-white border-b border-gray-200">
                                <p class="text-gray-900 whitespace-no-wrap">Editor</p>
                            </td>
                            <td class="px-5 py-5 text-sm bg-white border-b border-gray-200">
                                <p class="text-gray-900 whitespace-no-wrap">
                                    Jan 10, 2020
                                </p>
                            </td>
                            <td class="px-5 py-5 text-sm bg-white border-b border-gray-200">
                                <span
                                    class="relative inline-block px-3 py-1 font-semibold leading-tight text-orange-900">
                                    <span aria-hidden
                                        class="absolute inset-0 bg-orange-200 rounded-full opacity-50"></span>
                                    <span class="relative">Suspended</span>
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td class="px-5 py-5 text-sm bg-white">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 w-10 h-10">
                                        <img class="w-full h-full rounded-full"
                                            src="https://images.unsplash.com/photo-1522609925277-66fea332c575?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2.2&h=160&w=160&q=80"
                                            alt="" />
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-gray-900 whitespace-no-wrap">
                                            Alonzo Cox
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-5 text-sm bg-white">
                                <p class="text-gray-900 whitespace-no-wrap">Admin</p>
                            </td>
                            <td class="px-5 py-5 text-sm bg-white">
                                <p class="text-gray-900 whitespace-no-wrap">Jan 18, 2020</p>
                            </td>
                            <td class="px-5 py-5 text-sm bg-white">
                                <span
                                    class="relative inline-block px-3 py-1 font-semibold leading-tight text-red-900">
                                    <span aria-hidden
                                        class="absolute inset-0 bg-red-200 rounded-full opacity-50"></span>
                                    <span class="relative">Inactive</span>
                                </span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <p class="pt-3 text-gray-600">
                Source: <a class="underline" href="https://tailwindcomponents.com/component/table-responsive-with-filters">https://tailwindcomponents.com/component/table-responsive-with-filters</a>
            </p>
        </div>
    </main>
    {{-- main content end --}}
    
</x-layout>