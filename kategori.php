<?php
include 'koneksi.php';

if (isset($_POST['simpan_kategori'])) {
    $id        = $_POST['id_kategori'];
    $nama      = mysqli_real_escape_string($conn, $_POST['nama_kategori']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);

    if ($id === "") {
        mysqli_query($conn, "INSERT INTO kategori_produk (nama_kategori, deskripsi) VALUES ('$nama', '$deskripsi')");
    } else {
        mysqli_query($conn, "UPDATE kategori_produk SET nama_kategori='$nama', deskripsi='$deskripsi' WHERE id_kategori='$id'");
    }
    header("Location: kategori.php");
    exit;
}

$edit = ['id_kategori' => '', 'nama_kategori' => '', 'deskripsi' => ''];
if (isset($_GET['edit'])) {
    $id_edit = (int) $_GET['edit'];
    $res = mysqli_query($conn, "SELECT * FROM kategori_produk WHERE id_kategori=$id_edit");
    if ($row = mysqli_fetch_assoc($res)) {
        $edit = $row;
    }
}
?>
<head>
    <meta charset="UTF-8">
    <title>Kategori - Toko Ayudia</title>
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
            <a href="index.php" class="btn btn-outline-primary">Produk</a>
            <a href="kategori.php" class="btn btn-primary">Kategori</a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white">Form Kategori</div>
                <div class="card-body">
                    <form method="POST">
                        <input type="hidden" name="id_kategori" value="<?= htmlspecialchars($edit['id_kategori']) ?>">
                        <div class="mb-3">
                            <label class="form-label">Nama Kategori</label>
                            <input type="text" name="nama_kategori" class="form-control" value="<?= htmlspecialchars($edit['nama_kategori']) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="deskripsi" class="form-control" rows="2"><?= htmlspecialchars($edit['deskripsi']) ?></textarea>
                        </div>
                        <button type="submit" name="simpan_kategori" class="btn btn-success w-100">Simpan</button>
                        <?php if ($edit['id_kategori'] !== ''): ?>
                            <a href="kategori.php" class="btn btn-secondary w-100 mt-2">Batal</a>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white">Daftar Kategori</div>
                <div class="card-body">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th width="60">No</th>
                                <th>Nama Kategori</th>
                                <th>Deskripsi</th>
                                <th width="140">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        $no = 1;
                        $q = mysqli_query($conn, "SELECT * FROM kategori_produk ORDER BY id_kategori DESC");
                        while ($r = mysqli_fetch_assoc($q)):
                        ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= htmlspecialchars($r['nama_kategori']) ?></td>
                                <td><?= htmlspecialchars($r['deskripsi']) ?></td>
                                <td>
                                    <a href="kategori.php?edit=<?= $r['id_kategori'] ?>" class="btn btn-warning btn-sm">Edit</a>
                                    <a href="hapus.php?target=kategori&id=<?= $r['id_kategori'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus kategori ini?')">Hapus</a>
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
</body>
</html>