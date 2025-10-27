<?php
include 'config.php';

$id = $_GET['id'];

// ambil data barang
$stmt = $conn->prepare("SELECT * FROM barang WHERE id = ?");
$stmt->execute([$id]);
$barang = $stmt->fetch(PDO::FETCH_ASSOC);

// ambil data bahan baku
$stmt2 = $conn->prepare("SELECT * FROM bahan_baku WHERE id_barang = ?");
$stmt2->execute([$id]);
$bahan_baku = $stmt2->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Barang</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen p-8">

<div class="max-w-4xl mx-auto bg-white p-6 rounded-2xl shadow-lg">
    <h2 class="text-2xl font-bold mb-4">Detail Barang</h2>

    <div class="space-y-2 mb-6">
        <p><strong>Kode Barang:</strong> <?= htmlspecialchars($barang['kode_barang']) ?></p>
        <p><strong>Nama Barang:</strong> <?= htmlspecialchars($barang['nama_barang']) ?></p>
        <p><strong>Kategori:</strong> <?= htmlspecialchars($barang['kategori']) ?></p>
    </div>

    <h3 class="text-xl font-semibold mb-3">Daftar Bahan Baku</h3>
    <table class="w-full border-collapse border border-gray-300">
        <thead class="bg-gray-200">
            <tr>
                <th class="border border-gray-300 px-4 py-2">Kode Bahan</th>
                <th class="border border-gray-300 px-4 py-2">Nama Bahan</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($bahan_baku as $b): ?>
            <tr class="hover:bg-gray-50">
                <td class="border border-gray-300 px-4 py-2"><?= htmlspecialchars($b['kode_bahan']) ?></td>
                <td class="border border-gray-300 px-4 py-2"><?= htmlspecialchars($b['nama_bahan']) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <a href="index.php" class="inline-block mt-6 bg-gray-300 text-gray-700 px-4 py-2 rounded hover:bg-gray-400">← Kembali</a>
</div>

</body>
</html>
