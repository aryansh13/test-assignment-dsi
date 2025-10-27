<?php
include 'config.php';
$id = $_GET['id'];

// ambil data barang
$stmt = $conn->prepare("SELECT * FROM barang WHERE id = ?");
$stmt->execute([$id]);
$barang = $stmt->fetch(PDO::FETCH_ASSOC);

// ambil bahan baku
$stmt = $conn->prepare("SELECT * FROM bahan_baku WHERE id_barang = ?");
$stmt->execute([$id]);
$bahan = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $kode_barang = $_POST['kode_barang'];
    $nama_barang = $_POST['nama_barang'];
    $kategori = $_POST['kategori'];

    // update data barang
    $stmt = $conn->prepare("UPDATE barang SET kode_barang=?, nama_barang=?, kategori=? WHERE id=?");
    $stmt->execute([$kode_barang, $nama_barang, $kategori, $id]);

    // update bahan baku
    foreach ($_POST['kode_bahan'] as $i => $kode_bahan) {
        $nama_bahan = $_POST['nama_bahan'][$i];
        $id_bahan = $_POST['id_bahan'][$i] ?? null;

        if ($kode_bahan != '' && $nama_bahan != '') {
            if ($id_bahan) {
                // update bahan lama
                $stmt = $conn->prepare("UPDATE bahan_baku SET kode_bahan=?, nama_bahan=? WHERE id=?");
                $stmt->execute([$kode_bahan, $nama_bahan, $id_bahan]);
            } else {
                // tambahkan bahan baru
                $stmt = $conn->prepare("INSERT INTO bahan_baku (id_barang, kode_bahan, nama_bahan) VALUES (?, ?, ?)");
                $stmt->execute([$id, $kode_bahan, $nama_bahan]);
            }
        }
    }

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Barang</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 flex justify-center py-10">

<div class="bg-white shadow-lg rounded-xl p-8 w-full max-w-2xl">
    <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">Edit Barang</h2>

    <form method="POST" class="space-y-6">
        <div>
            <label class="block text-gray-700 font-medium mb-2">Kode Barang:</label>
            <input type="text" name="kode_barang" value="<?= htmlspecialchars($barang['kode_barang']) ?>"
                   class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
        </div>

        <div>
            <label class="block text-gray-700 font-medium mb-2">Nama Barang:</label>
            <input type="text" name="nama_barang" value="<?= htmlspecialchars($barang['nama_barang']) ?>"
                   class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
        </div>

        <div>
            <label class="block text-gray-700 font-medium mb-2">Kategori:</label>
            <input type="text" name="kategori" value="<?= htmlspecialchars($barang['kategori']) ?>"
                   class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
        </div>

        <div>
            <h3 class="text-lg font-semibold text-gray-800 mb-3">Bahan Baku:</h3>
            <div id="bahan-list" class="space-y-3">
                <?php foreach ($bahan as $b): ?>
                    <div class="flex space-x-3 items-center">
                        <input type="hidden" name="id_bahan[]" value="<?= $b['id'] ?>">
                        <input type="text" name="kode_bahan[]" value="<?= htmlspecialchars($b['kode_bahan']) ?>"
                               placeholder="Kode Bahan"
                               class="flex-1 border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        <input type="text" name="nama_bahan[]" value="<?= htmlspecialchars($b['nama_bahan']) ?>"
                               placeholder="Nama Bahan"
                               class="flex-1 border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </div>
                <?php endforeach; ?>
            </div>

            <button type="button" onclick="tambahBahan()"
                    class="mt-3 bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600 transition-all">
                + Tambah Bahan
            </button>
        </div>

        <div class="flex justify-center gap-4">
            <input type="submit" value="Update"
                   class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition-all cursor-pointer">
            
            <a href="index.php"
               class="bg-gray-500 text-white px-6 py-2 rounded-lg hover:bg-gray-600 transition-all">
                Kembali
            </a>
        </div>
    </form>
</div>

<script>
function tambahBahan() {
    const div = document.createElement('div');
    div.classList.add('flex', 'space-x-3', 'items-center', 'mt-2');
    div.innerHTML = `
        <input type="hidden" name="id_bahan[]" value="">
        <input type="text" name="kode_bahan[]" placeholder="Kode Bahan"
               class="flex-1 border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
        <input type="text" name="nama_bahan[]" placeholder="Nama Bahan"
               class="flex-1 border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
    `;
    document.getElementById('bahan-list').appendChild(div);
}
</script>

</body>
</html>
