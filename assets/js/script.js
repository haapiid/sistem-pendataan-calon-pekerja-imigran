// Data Kelurahan berdasarkan Kecamatan
const kelurahanData = {
    "Margadana": ["Cabawan", "Kaligangsa", "Kalinyamat Kulon", "Krandon", "Margadana", "Pesurungan Lor", "Sumurpanggang"],
    "Tegal Barat": ["Debong Lor", "Kemandungan", "Kraton", "Muarareja", "Pekauman", "Pesurungan Kidul", "Tegalsari"],
    "Tegal Selatan": ["Bandung", "Debong Kidul", "Debong Kulon", "Debong Tengah", "Kalinyamat Wetan", "Keturen", "Randugunting"],
    "Tegal Timur": ["Tunon", "Kejambon", "Mangkusuman", "Mintaragen", "Panggung", "Slerok"]
};

document.addEventListener("DOMContentLoaded", function () {
    const kecamatanSelect = document.getElementById("kecamatan");
    const kelurahanSelect = document.getElementById("kelurahan");

    kecamatanSelect.addEventListener("change", function () {
        const kecamatan = this.value;
        kelurahanSelect.innerHTML = '<option value="">Pilih Kelurahan</option>'; // Reset pilihan

        if (kelurahanData[kecamatan]) {
            kelurahanData[kecamatan].forEach(kel => {
                const option = document.createElement("option");
                option.value = kel;
                option.textContent = kel;
                kelurahanSelect.appendChild(option);
            });
        }
    });
});
