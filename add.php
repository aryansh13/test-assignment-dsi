<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $kode_barang = $_POST['kode_barang'];
    $nama_barang = $_POST['nama_barang'];
    $kategori = $_POST['kategori'];

    // simpan ke tabel barang
    $stmt = $conn->prepare("INSERT INTO barang (kode_barang, nama_barang, kategori) VALUES (?, ?, ?)");
    $stmt->execute([$kode_barang, $nama_barang, $kategori]);
    $id_barang = $conn->lastInsertId();

    // simpan bahan baku
    foreach ($_POST['kode_bahan'] as $i => $kode_bahan) {
        $nama_bahan = $_POST['nama_bahan'][$i];
        if ($kode_bahan != '' && $nama_bahan != '') {
            $stmt = $conn->prepare("INSERT INTO bahan_baku (id_barang, kode_bahan, nama_bahan) VALUES (?, ?, ?)");
            $stmt->execute([$id_barang, $kode_bahan, $nama_bahan]);
        }
    }

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Barang</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">

<div class="bg-white p-8 rounded-2xl shadow-lg w-full max-w-2xl">
    <h2 class="text-2xl font-bold mb-6 text-center">Tambah Barang</h2>

    <form method="POST" class="space-y-6">
        <!-- Data Barang -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block font-medium mb-1">Kode Barang</label>
                <input type="text" name="kode_barang" required class="w-full border border-gray-300 p-2 rounded-md focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>
            <div>
                <label class="block font-medium mb-1">Nama Barang</label>
                <input type="text" name="nama_barang" required class="w-full border border-gray-300 p-2 rounded-md focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>
            <div class="md:col-span-2">
                <label class="block font-medium mb-1">Kategori</label>
                <input type="text" name="kategori" required class="w-full border border-gray-300 p-2 rounded-md focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>
        </div>

        <!-- Data Bahan Baku -->
        <div>
            <h3 class="text-lg font-semibold mb-2">Bahan Baku</h3>
            <div id="bahan-list" class="space-y-3">
                <div class="flex flex-col md:flex-row gap-2">
                    <input type="text" name="kode_bahan[]" placeholder="Kode Bahan" class="w-full md:w-1/2 border border-gray-300 p-2 rounded-md focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    <input type="text" name="nama_bahan[]" placeholder="Nama Bahan" class="w-full md:w-1/2 border border-gray-300 p-2 rounded-md focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>
            </div>

            <button type="button" onclick="tambahBahan()" class="mt-3 bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 transition">
                + Tambah Bahan
            </button>
        </div>

        <!-- Tombol Aksi -->
        <div class="flex justify-between mt-6">
            <a href="index.php" class="bg-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-400 transition">Kembali</a>
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 transition">Simpan</button>
        </div>
    </form>
</div>

<script>
function tambahBahan() {
    const div = document.createElement('div');
    div.className = 'flex flex-col md:flex-row gap-2';
    div.innerHTML = `
        <input type="text" name="kode_bahan[]" placeholder="Kode Bahan" class="w-full md:w-1/2 border border-gray-300 p-2 rounded-md focus:ring-2 focus:ring-blue-500 focus:outline-none">
        <input type="text" name="nama_bahan[]" placeholder="Nama Bahan" class="w-full md:w-1/2 border border-gray-300 p-2 rounded-md focus:ring-2 focus:ring-blue-500 focus:outline-none">
    `;
    document.getElementById('bahan-list').appendChild(div);
}
</script>

</body>
</html>
