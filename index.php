<?php
// 1. Mendefinisikan Variabel (Data Input)
$namaProduk = "Kopi Literan";
$hargaJual = 50000;  // Harga per unit
$hargaBeli = 35000;  // Modal per unit
$jumlahTerjual = 20; // Kuantitas penjualan

// 2. Melakukan Perhitungan
$totalPendapatan = $hargaJual * $jumlahTerjual;
$totalModal = $hargaBeli * $jumlahTerjual;
$labaBersih = $totalPendapatan - $totalModal;

// 3. Menampilkan Hasil ke Layar
echo "--- LAPORAN LABA PENJUALAN --- <br>";
echo "Produk: $namaProduk <br>";
echo "Jumlah Terjual: $jumlahTerjual botol <br>";
echo "------------------------------ <br>";
echo "Total Pendapatan: Rp " . number_format($totalPendapatan, 0, ',', '.') . "<br>";
echo "Total Modal: Rp " . number_format($totalModal, 0, ',', '.') . "<br>";
echo "------------------------------ <br>";
echo "Keuntungan (Laba): Rp " . number_format($labaBersih, 0, ',', '.') . "<br>";

// Logika sederhana untuk mengecek kondisi bisnis
if ($labaBersih > 0) {
    echo "Status: Bisnis Anda Untung! 🔥";
} elseif ($labaBersih < 0) {
    echo "Status: Bisnis Anda Rugi. ⚠️";
} else {
    echo "Status: Balik Modal (BEP). ⚖️";
}
?>