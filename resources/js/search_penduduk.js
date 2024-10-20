$(document).ready(function () {
    $("#search-penduduk").on("input", function () {
        let searchQuery = $(this).val();

        // Lakukan AJAX request untuk mendapatkan hasil pencarian
        $.ajax({
            url: "{{ route('search.penduduk') }}", // Route untuk pencarian
            method: "GET",
            data: { search_penduduk: searchQuery },
            success: function (data) {
                let result = $("#result-penduduk");
                result.empty(); // Kosongkan hasil sebelumnya

                // Jika tidak ada data ditemukan
                if (data.length === 0) {
                    result.append(`
                        <tr>
                            <td colspan="6" class="text-center text-gray-500">Not Found</td>
                        </tr>
                    `);
                } else {
                    // Loop melalui data dan append ke tbody
                    $.each(data, function (index, user) {
                        result.append(`
                            <tr>
                                <td class="px-5 py-5 text-sm bg-white border-b border-gray-200">
                                    <p class="text-gray-900 whitespace-no-wrap">${
                                        user.tahun
                                    }</p>
                                </td>
                                <td class="px-5 py-5 text-sm bg-white border-b border-gray-200">
                                    <p class="text-gray-900 whitespace-no-wrap">${
                                        user.x1_laki_laki
                                    }</p>
                                </td>
                                <td class="px-5 py-5 text-sm bg-white border-b border-gray-200">
                                    <p class="text-gray-900 whitespace-no-wrap">${
                                        user.x2_perempuan
                                    }</p>
                                </td>
                                <td class="px-5 py-5 text-sm bg-white border-b border-gray-200">
                                    <p class="text-gray-900 whitespace-no-wrap">${
                                        user.y_jumlah_penduduk
                                    }</p>
                                </td>
                                <td class="px-5 py-5 text-sm bg-white border-b border-gray-200">
                                    <p class="text-gray-900 whitespace-no-wrap">${new Date(
                                        user.created_at
                                    ).toLocaleDateString()}</p>
                                </td>
                                <td class="flex justify-center gap-2 px-5 py-5 text-sm bg-white border-b border-gray-200">
                                    <a href="{{ url('/user/edit/') }}/${
                                        user.id
                                    }">
                                        <span class="relative inline-block px-3 py-1 font-semibold leading-tight text-green-900 group">
                                            <i class="text-xl fa-solid fa-user-pen text-slate-900 group-hover:text-blue-600"></i>
                                        </span>
                                    </a>
                                    <a href="{{ url('/user/delete/') }}/${
                                        user.id
                                    }" onclick="return confirm('Are you sure you want to delete this Data?')">
                                        <span class="relative inline-block px-3 py-1 font-semibold leading-tight text-red-900 group">
                                            <i class="text-xl fa-solid fa-trash-can text-slate-900 group-hover:text-red-600"></i>
                                        </span>
                                    </a>
                                </td>
                            </tr>
                        `);
                    });
                }
            },
            error: function (err) {
                console.log(err);
            },
        });
    });
});
