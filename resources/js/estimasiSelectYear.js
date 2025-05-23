// Ambil elemen select
const tahunAwal = document.getElementById("tahun_awal");
const tahunAkhir = document.getElementById("tahun_akhir");

// Dapatkan tahun saat ini
const tahunSekarang = 2024;

// console.log("tahun sekarang :", tahunSekarang);
// Looping untuk menambahkan pilihan tahun awal (10 tahun ke depan)
for (let i = tahunSekarang; i <= tahunSekarang + 10; i++) {
    let option = document.createElement("option");
    option.value = i;
    option.textContent = i;
    tahunAwal.appendChild(option);
}

// Event listener untuk mengatur pilihan tahun akhir
tahunAwal.addEventListener("change", function () {
    const selectedTahunAwal = parseInt(this.value);

    // Bersihkan pilihan tahun akhir sebelumnya
    tahunAkhir.innerHTML = '<option value="">Pilih Tahun Akhir</option>';

    // Jika tahun awal dipilih, tambahkan opsi tahun akhir mulai dari tahun awal
    // hingga 10 tahun ke depan
    if (selectedTahunAwal) {
        for (let i = selectedTahunAwal; i <= selectedTahunAwal + 10; i++) {
            let option = document.createElement("option");
            option.value = i;
            option.textContent = i;
            tahunAkhir.appendChild(option);
        }
    }
});
