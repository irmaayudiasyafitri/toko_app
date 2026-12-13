<?php
include 'koneksi.php';

if (isset($_POST['simpan_produk'])) {
    $id          = $_POST['id_produk'];
    $sku         = mysqli_real_escape_string($conn, $_POST['sku']);
    $nama        = mysqli_real_escape_string($conn, $_POST['nama_produk']);
    $id_kategori = (int) $_POST['id_kategori'];
    $stok        = (int) $_POST['stok'];
    $harga_jual  = (float) $_POST['harga_jual'];
    $status      = mysqli_real_escape_string($conn, $_POST['status_aktif']);

    if ($id === "") {
        $sql = "INSERT INTO produk (sku, nama_produk, id_kategori, stok, harga_jual, status_aktif)
                VALUES ('$sku', '$nama', $id_kategori, $stok, $harga_jual, '$status')";
    } else {
        $sql = "UPDATE produk SET sku='$sku', nama_produk='$nama', id_kategori=$id_kategori,
                stok=$stok, harga_jual=$harga_jual, status_aktif='$status' WHERE id_produk=" . (int)$id;
    }
    mysqli_query($conn, $sql);
    header("Location: index.php");
    exit;
}

$edit = [
    'id_produk' => '', 'sku' => '', 'nama_produk' => '',
    'id_kategori' => '', 'stok' => 0, 'harga_jual' => 0, 'status_aktif' => 'aktif'
];
if (isset($_GET['edit'])) {
    $id_edit = (int) $_GET['edit'];
    $res = mysqli_query($conn, "SELECT * FROM produk WHERE id_produk=$id_edit");
    if ($row = mysqli_fetch_assoc($res)) {
        $edit = $row;
    }
}

$filter_kat = isset($_GET['kategori']) ? (int) $_GET['kategori'] : 0;
$cari = isset($_GET['cari']) ? mysqli_real_escape_string($conn, $_GET['cari']) : '';
?>
<head>
    <meta charset="UTF-8">
    <title>Daftar Produk - Toko Ayudia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4 no-print">
        <div>
            <h3 class="m-0 brand-title">Toko Ayudia</h3>
            <div class="brand-subtitle">Sistem Manajemen Produk & Kategori</div>
        </div>
        <div>
            <a href="index.php" class="btn btn-primary">Produk</a>
            <a href="kategori.php" class="btn btn-outline-primary">Kategori</a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">Form Produk</div>
                <div class="card-body">
                    <form method="POST">
                        <input type="hidden" name="id_produk" value="<?= htmlspecialchars($edit['id_produk']) ?>">
                        <div class="mb-2">
                            <label class="form-label">Kode SKU</label>
                            <input type="text" name="sku" class="form-control" value="<?= htmlspecialchars($edit['sku']) ?>" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Nama Produk</label>
                            <input type="text" name="nama_produk" class="form-control" value="<?= htmlspecialchars($edit['nama_produk']) ?>" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Kategori</label>
                            <select name="id_kategori" class="form-select" required>
                                <option value="">-- Pilih Kategori --</option>
                                <?php
                                $kat_q = mysqli_query($conn, "SELECT * FROM kategori_produk ORDER BY nama_kategori ASC");
                                while ($k = mysqli_fetch_assoc($kat_q)):
                                    $sel = ($k['id_kategori'] == $edit['id_kategori']) ? 'selected' : '';
                                ?>
                                    <option value="<?= $k['id_kategori'] ?>" <?= $sel ?>><?= htmlspecialchars($k['nama_kategori']) ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="row">
                            <div class="col-6 mb-2">
                                <label class="form-label">Stok</label>
                                <input type="number" name="stok" class="form-control" value="<?= htmlspecialchars($edit['stok']) ?>" required>
                            </div>
                            <div class="col-6 mb-2">
                                <label class="form-label">Harga (Rp)</label>
                                <input type="number" step="0.01" name="harga_jual" class="form-control" value="<?= htmlspecialchars($edit['harga_jual']) ?>" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select name="status_aktif" class="form-select">
                                <option value="aktif" <?= $edit['status_aktif'] === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                                <option value="nonaktif" <?= $edit['status_aktif'] === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                            </select>
                        </div>
                        <button type="submit" name="simpan_produk" class="btn btn-success w-100">Simpan Produk</button>
                        <?php if ($edit['id_produk'] !== ''): ?>
                            <a href="index.php" class="btn btn-secondary w-100 mt-2">Batal</a>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">Katalog Produk Toko</div>
                <div class="card-body">
                    <form method="GET" class="row g-2 mb-3">
                        <div class="col-md-5">
                            <input type="text" name="cari" class="form-control" placeholder="Cari nama atau SKU..." value="<?= htmlspecialchars($cari) ?>">
                        </div>
                        <div class="col-md-4">
                            <select name="kategori" class="form-select">
                                <option value="0">Semua Kategori</option>
                                <?php
                                $kat_f = mysqli_query($conn, "SELECT * FROM kategori_produk ORDER BY nama_kategori ASC");
                                while ($kf = mysqli_fetch_assoc($kat_f)):
                                    $fsel = ($kf['id_kategori'] == $filter_kat) ? 'selected' : '';
                                ?>
                                    <option value="<?= $kf['id_kategori'] ?>" <?= $fsel ?>><?= htmlspecialchars($kf['nama_kategori']) ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <button type="submit" class="btn btn-dark w-100">Filter</button>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>SKU</th>
                                    <th>Produk</th>
                                    <th>Kategori</th>
                                    <th>Stok</th>
                                    <th>Harga</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php
                            $where = ["1=1"];
                            if ($filter_kat > 0) {
                                $where[] = "p.id_kategori = $filter_kat";
                            }
                            if ($cari !== '') {
                                $where[] = "(p.nama_produk LIKE '%$cari%' OR p.sku LIKE '%$cari%')";
                            }
                            $where_sql = implode(" AND ", $where);

                            $sql_produk = "SELECT p.*, k.nama_kategori
                                           FROM produk p
                                           INNER JOIN kategori_produk k ON p.id_kategori = k.id_kategori
                                           WHERE $where_sql
                                           ORDER BY p.id_produk DESC";
                            $q_produk = mysqli_query($conn, $sql_produk);
                            while ($row = mysqli_fetch_assoc($q_produk)):
                            ?>
                                <tr>
                                    <td><code><?= htmlspecialchars($row['sku']) ?></code></td>
                                    <td><?= htmlspecialchars($row['nama_produk']) ?></td>
                                    <td><?= htmlspecialchars($row['nama_kategori']) ?></td>
                                    <td><?= (int) $row['stok'] ?></td>
                                    <td>Rp <?= number_format($row['harga_jual'], 0, ',', '.') ?></td>
                                    <td>
                                        <span class="badge bg-<?= $row['status_aktif'] === 'aktif' ? 'success' : 'secondary' ?>">
                                            <?= htmlspecialchars($row['status_aktif']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="index.php?edit=<?= $row['id_produk'] ?>" class="btn btn-warning btn-sm">Edit</a>
                                        <a href="hapus.php?target=produk&id=<?= $row['id_produk'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus produk ini?')">Hapus</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>