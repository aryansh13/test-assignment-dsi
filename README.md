# 🧾 CRUD Barang & Bahan Baku — PHP Native + TailwindCSS

Proyek ini adalah aplikasi **CRUD (Create, Read, Update, Delete)** sederhana menggunakan **PHP Native** dan **MySQL (PDO)** dengan tampilan modern berbasis **Tailwind CSS**.

Aplikasi ini memungkinkan pengguna untuk:
- ✅ Menambahkan data barang beserta bahan bakunya  
- ✏️ Mengubah data barang dan bahan baku  
- ❌ Menghapus data barang beserta bahan baku terkait  
- 👀 Menampilkan daftar barang dan bahan baku yang tersimpan  

---

## 🚀 Fitur Utama

### Barang
- Tambah barang baru dengan kode, nama, dan kategori.
- Edit informasi barang.
- Hapus barang (otomatis menghapus bahan baku terkait).

### Bahan Baku
- Tambahkan satu atau lebih bahan baku untuk setiap barang.
- Edit bahan baku tanpa menghapus data lama.
- Tambahkan bahan baku baru saat mengedit barang.
- Setiap bahan baku berelasi dengan barang melalui kolom `id_barang`.

---