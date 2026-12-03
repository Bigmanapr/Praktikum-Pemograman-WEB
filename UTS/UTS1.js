console.log("JavaScript berhasil dijalankan!");
console.log("Informasi: Perpustakaan Kampus");

function cekLayanan(nama) {
    let pesan = "";

    if (nama === "Peminjaman Buku") {
        pesan = "Peminjaman Buku buka pukul 08.00 - 15.00 WIB.";
    } 
    else if (nama === "Pengembalian Buku") {
        pesan = "Pengembalian Buku buka pukul 08.00 - 15.00 WIB.";
    } 
    else if (nama === "Ruang Baca") {
        pesan = "Ruang Baca buka pukul 08.00 - 16.00 WIB.";
    }

    alert(pesan);

    document.getElementById("info").innerHTML = pesan;

    console.log("Layanan dipilih: " + nama);
    console.log("Informasi: " + pesan);
}