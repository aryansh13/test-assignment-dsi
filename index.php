<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Barang</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body class="bg-gray-100 min-h-screen p-8">

    <div class="max-w-5xl mx-auto bg-white rounded-2xl shadow-lg p-6">
        <h2 class="text-2xl font-bold mb-4 text-gray-800">Daftar Barang</h2>
        <a href="add.php" class="inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition mb-4">
            + Tambah Barang
        </a>

        <table class="w-full border-collapse border border-gray-300 text-left">
            <thead class="bg-gray-200">
                <tr>
                    <th class="border border-gray-300 px-4 py-2">Kode Barang</th>
                    <th class="border border-gray-300 px-4 py-2">Nama Barang</th>
                    <th class="border border-gray-300 px-4 py-2">Kategori</th>
                    <th class="border border-gray-300 px-4 py-2 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                include 'config.php';
                $stmt = $conn->query("SELECT * FROM barang");
                $barang = $stmt->fetchAll(PDO::FETCH_ASSOC);
                foreach ($barang as $b):
                ?>
                    <tr class="hover:bg-gray-50 transition">
                        <td class="border border-gray-300 px-4 py-2"><?= htmlspecialchars($b['kode_barang']) ?></td>
                        <td class="border border-gray-300 px-4 py-2"><?= htmlspecialchars($b['nama_barang']) ?></td>
                        <td class="border border-gray-300 px-4 py-2"><?= htmlspecialchars($b['kategori']) ?></td>
                        <td class="border border-gray-300 px-4 py-2 flex items-center justify-center gap-3">
                            <a href="detail.php?id=<?= $b['id'] ?>" class="text-blue-600 hover:text-blue-800 transform hover:scale-110 transition" title="Detail">
                                <i class="ph ph-eye text-xl"></i>
                            </a>
                            <a href="edit.php?id=<?= $b['id'] ?>" class="text-yellow-600 hover:text-yellow-800 transform hover:scale-110 transition" title="Edit">
                                <i class="ph ph-pencil-simple text-xl"></i>
                            </a>
                            <a href="#"
                                onclick="confirmDelete(<?= $b['id'] ?>)"
                                class="text-red-600 hover:text-red-800 transform hover:scale-110 transition"
                                title="Hapus">
                                <i class="ph ph-trash-simple text-xl"></i>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <script>
        function confirmDelete(id) {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Data yang dihapus tidak dapat dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "delete.php?id=" + id;
                }
            })
        }
    </script>
</body>

</html>