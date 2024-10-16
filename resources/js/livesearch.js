document.getElementById("search").addEventListener("input", function (e) {
    e.preventDefault();

    let searchQuery = document.querySelector('input[name="search"]').value;

    // Gunakan searchUrl yang didefinisikan di Blade
    fetch(searchUrl + "?search=" + searchQuery)
        .then((response) => response.json())
        .then((data) => {
            let result = document.getElementById("result");
            result.innerHTML = ""; // Kosongkan hasil sebelumnya

            // Jika tidak ada data ditemukan
            if (data.length === 0) {
                result.innerHTML = `
                    <tr>
                        <td colspan="6" class="text-center text-gray-500">Not Found</td>
                    </tr>
                `;
            } else {
                data.forEach((user) => {
                    result.innerHTML += `
                        <tr>
                            <td class="px-5 py-5 text-sm bg-white border-b border-gray-200">
                                <p class="text-gray-900 whitespace-no-wrap">${
                                    user.name
                                }</p>
                            </td>
                            <td class="px-5 py-5 text-sm bg-white border-b border-gray-200">
                                <p class="text-gray-900 whitespace-no-wrap">${
                                    user.email
                                }</p>
                            </td>
                            <td class="px-5 py-5 text-sm bg-white border-b border-gray-200">
                                <p class="text-gray-900 whitespace-no-wrap">${
                                    user.email_verified_at
                                        ? "verified"
                                        : "unverified"
                                }</p>
                            </td>
                            <td class="px-5 py-5 text-sm bg-white border-b border-gray-200">
                                <p class="text-gray-900 whitespace-no-wrap">${
                                    user.role
                                }</p>
                            </td>
                            <td class="px-5 py-5 text-sm bg-white border-b border-gray-200">
                                <p class="text-gray-900 whitespace-no-wrap">${new Date(
                                    user.created_at
                                ).toLocaleDateString()}</p>
                            </td>
                            <td class="flex justify-center gap-2 px-5 py-5 text-sm bg-white border-b border-gray-200">
                                <a href="/user/edit/${user.id}">
                                    <span class="relative inline-block px-3 py-1 font-semibold leading-tight text-green-900 group">
                                        <i class="text-xl fa-solid fa-user-pen text-slate-900 group-hover:text-blue-600"></i>
                                    </span>
                                </a>
                                <a href="/user/delete/${
                                    user.id
                                }" onclick="return confirm('Are you sure you want to delete this Data?')">
                                    <span class="relative inline-block px-3 py-1 font-semibold leading-tight text-red-900 group">
                                        <i class="text-xl fa-solid fa-trash-can text-slate-900 group-hover:text-red-600"></i>
                                    </span>
                                </a>
                            </td>
                        </tr>
                    `;
                });
            }
        })
        .catch((err) => console.log(err));
});
