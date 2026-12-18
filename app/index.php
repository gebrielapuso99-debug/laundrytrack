<?php
include 'config.php';

// Daftar harga per kg
$harga_layanan = [
    'Cuci Komplit' => 7000,
    'Cuci Kering'  => 5000,
    'Setrika Saja' => 4000,
    'Express'      => 12000
];

// Proses Tambah Pesanan
if (isset($_POST['tambah'])) {
    $nama    = mysqli_real_escape_string($conn, $_POST['nama_pelanggan']);
    $no_hp   = mysqli_real_escape_string($conn, $_POST['no_hp']);
    $layanan = mysqli_real_escape_string($conn, $_POST['layanan']);
    $berat   = floatval($_POST['berat']);
    $total   = intval($berat * ($harga_layanan[$layanan] ?? 7000));

    mysqli_query($conn, "INSERT INTO pesanan (nama_pelanggan, no_hp, layanan, berat, total_harga, status) 
                         VALUES ('$nama', '$no_hp', '$layanan', '$berat', '$total', 'Antri')");
    header("Location: index.php?pesan=berhasil");
    exit;
}

// Proses Pencarian
$cari = isset($_GET['cari']) ? mysqli_real_escape_string($conn, $_GET['cari']) : '';
$query_str = "SELECT * FROM pesanan";
if ($cari !== '') {
    $query_str .= " WHERE nama_pelanggan LIKE '%$cari%' OR no_hp LIKE '%$cari%' OR status LIKE '%$cari%'";
}
$query_str .= " ORDER BY id DESC";
$result = mysqli_query($conn, $query_str);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LaundryTrack - Sistem Status Laundry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-primary shadow-sm mb-4">
    <div class="container">
        <span class="navbar-brand mb-0 h1">🧺 LaundryTrack</span>
        <span class="text-white small">Docker Web + MySQL Server</span>
    </div>
</nav>

<div class="container">
    <div class="row g-4">
        <!-- Form Tambah -->
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header bg-white fw-bold">Tambah Pesanan Baru</div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-2">
                            <label class="form-label">Nama Pelanggan</label>
                            <input type="text" name="nama_pelanggan" class="form-control" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">No. HP / WhatsApp</label>
                            <input type="text" name="no_hp" class="form-control" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Jenis Layanan</label>
                            <select name="layanan" class="form-select" required>
                                <?php foreach ($harga_layanan as $nama_l => $harga): ?>
                                    <option value="<?= $nama_l ?>"><?= $nama_l ?> (Rp<?= number_format($harga, 0, ',', '.') ?>/kg)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Berat (kg)</label>
                            <input type="number" step="0.1" min="0.1" name="berat" class="form-control" required>
                        </div>
                        <button type="submit" name="tambah" class="btn btn-primary w-100">Simpan Pesanan</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Tabel Status Laundry -->
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <span class="fw-bold">Daftar Status Laundry</span>
                    <form method="GET" class="d-flex">
                        <input type="text" name="cari" class="form-control form-control-sm me-2" placeholder="Cari nama / status..." value="<?= htmlspecialchars($cari) ?>">
                        <button type="submit" class="btn btn-sm btn-outline-primary">Cari</button>
                    </form>
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Pelanggan</th>
                                <th>Layanan</th>
                                <th>Berat / Total</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        $no = 1;
                        $badge_map = [
                            'Antri'     => 'secondary',
                            'Dicuci'    => 'info',
                            'Disetrika' => 'warning',
                            'Selesai'   => 'success',
                            'Diambil'   => 'dark'
                        ];
                        while ($row = mysqli_fetch_assoc($result)):
                            $badge = $badge_map[$row['status']] ?? 'secondary';
                        ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td>
                                    <strong><?= htmlspecialchars($row['nama_pelanggan']) ?></strong><br>
                                    <small class="text-muted"><?= htmlspecialchars($row['no_hp']) ?></small>
                                </td>
                                <td><?= htmlspecialchars($row['layanan']) ?></td>
                                <td>
                                    <?= $row['berat'] ?> kg<br>
                                    <small class="text-success fw-bold">Rp<?= number_format($row['total_harga'], 0, ',', '.') ?></small>
                                </td>
                                <td><span class="badge bg-<?= $badge ?>"><?= $row['status'] ?></span></td>
                                <td>
                                    <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Status</a>
                                    <a href="hapus.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus pesanan ini?')">Hapus</a>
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
