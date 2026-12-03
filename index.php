<?php
require 'koneksi.php';

// Jumlah produk per halaman
$limit = 10;

// Menentukan halaman aktif
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;

if ($page < 1) {
    $page = 1;
}

// Menghitung total produk
$sqlTotal = "SELECT COUNT(*) AS total FROM produk";
$queryTotal = mysqli_query($koneksi, $sqlTotal);
$totalData = (int) mysqli_fetch_assoc($queryTotal)['total'];

// Menghitung jumlah halaman
$totalPages = max(1, (int) ceil($totalData / $limit));

// Pastikan halaman tidak melebihi halaman terakhir
$page = min($page, $totalPages);

// Menghitung posisi data
$offset = ($page - 1) * $limit;

// Mengambil produk sesuai halaman
$sql = "SELECT
            p.id_produk,
            p.merk,
            p.nama_produk,
            p.harga,
            p.stok,
            k.nama_kategori
        FROM produk AS p
        INNER JOIN kategori AS k
            ON k.id_kategori = p.id_kategori
        ORDER BY p.id_produk
        LIMIT $limit OFFSET $offset";

$hasil = mysqli_query($koneksi, $sql);
?>

<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Produk</title>
    <link rel="stylesheet" href="index.css">
</head>

<body>

    <h1>Daftar Produk</h1>

    <p><a href="pelanggan.php">Kelola pelanggan</a></p>
    <p><a href="tambah.php">Tambah produk</a></p>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Kategori</th>
                    <th>Merk</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php while ($baris = mysqli_fetch_assoc($hasil)): ?>
                    <tr>
                        <td><?= e($baris['nama_produk']) ?></td>
                        <td><?= e($baris['nama_kategori']) ?></td>
                        <td><?= e($baris['merk'] ?? '-') ?></td>
                        <td>
                            Rp <?= e(number_format((float) $baris['harga'], 0, ',', '.')) ?>
                        </td>
                        <td><?= e($baris['stok']) ?></td>
                        <td>
                            <a href="edit.php?id=<?= e($baris['id_produk']) ?>">Edit</a>

                            <form method="post" action="hapus.php">
                                <input
                                    type="hidden"
                                    name="id"
                                    value="<?= e($baris['id_produk']) ?>"
                                >

                                <button
                                    type="submit"
                                    onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?')"
                                >
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <?php if ($totalData === 0): ?>

        <p>Belum ada produk.</p>

    <?php else: ?>

        <p>
            Menampilkan halaman <?= $page ?> dari <?= $totalPages ?>
            (Total <?= $totalData ?> produk)
        </p>

        <nav class="pagination" aria-label="Navigasi halaman produk">

            <?php if ($page > 1): ?>
                <a href="?page=<?= $page - 1 ?>">Previous</a>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a
                    href="?page=<?= $i ?>"
                    class="<?= $i === $page ? 'active' : '' ?>"
                    <?= $i === $page ? 'aria-current="page"' : '' ?>
                >
                    <?= $i ?>
                </a>
            <?php endfor; ?>

            <?php if ($page < $totalPages): ?>
                <a href="?page=<?= $page + 1 ?>">Next</a>
            <?php endif; ?>

        </nav>

    <?php endif; ?>

</body>
</html>
