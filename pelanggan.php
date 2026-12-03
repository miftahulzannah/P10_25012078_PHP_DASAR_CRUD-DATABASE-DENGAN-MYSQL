<?php
require 'koneksi.php';

// Jumlah pelanggan per halaman
$limit = 10;

// Menentukan halaman aktif
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;

if ($page < 1) {
    $page = 1;
}

// Menghitung total pelanggan
$sqlTotal = "SELECT COUNT(*) AS total FROM pelanggan";
$queryTotal = mysqli_query($koneksi, $sqlTotal);
$totalData = (int) mysqli_fetch_assoc($queryTotal)['total'];

// Menghitung total halaman
$totalPages = max(1, (int) ceil($totalData / $limit));

// Pastikan halaman tidak melebihi halaman terakhir
$page = min($page, $totalPages);

// Menghitung posisi data
$offset = ($page - 1) * $limit;

// Mengambil data pelanggan sesuai halaman
$sql = "SELECT
            p.id_pelanggan,
            p.nama_pelanggan,
            p.alamat,
            p.no_handphone,
            j.jenis
        FROM pelanggan AS p
        INNER JOIN jenis_pelanggan AS j
            ON j.id_jenis = p.id_jenis
        ORDER BY p.id_pelanggan
        LIMIT $limit OFFSET $offset";

$hasil = mysqli_query($koneksi, $sql);
?>

<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Pelanggan</title>
    <link rel="stylesheet" href="pelanggan.css">
</head>

<body>

    <h1>Daftar Pelanggan</h1>

    <p><a href="index.php">Daftar produk</a></p>
    <p><a href="tambah_pelanggan.php">Tambah pelanggan</a></p>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Nama pelanggan</th>
                    <th>Jenis pelanggan</th>
                    <th>Alamat</th>
                    <th>No. handphone</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php while ($baris = mysqli_fetch_assoc($hasil)): ?>
                    <tr>
                        <td><?= e($baris['nama_pelanggan']) ?></td>
                        <td><?= e($baris['jenis']) ?></td>
                        <td><?= e($baris['alamat'] ?? '-') ?></td>
                        <td><?= e($baris['no_handphone'] ?? '-') ?></td>

                        <td>
                            <a href="edit_pelanggan.php?id=<?= e($baris['id_pelanggan']) ?>">
                                Edit
                            </a>

                            <form method="post" action="hapus_pelanggan.php">
                                <input
                                    type="hidden"
                                    name="id"
                                    value="<?= e($baris['id_pelanggan']) ?>"
                                >

                                <button
                                    type="submit"
                                    onclick="return confirm('Apakah Anda yakin ingin menghapus pelanggan ini?')"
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

        <p>Belum ada pelanggan.</p>

    <?php else: ?>

        <p>
            Menampilkan halaman <?= $page ?> dari <?= $totalPages ?>
            (Total <?= $totalData ?> pelanggan)
        </p>

        <nav class="pagination" aria-label="Navigasi halaman pelanggan">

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