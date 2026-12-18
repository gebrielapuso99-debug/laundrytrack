<?php
include 'config.php';
$id = intval($_GET['id']);
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM pesanan WHERE id=$id"));

if (!$data) {
    header("Location: index.php");
    exit;
}

if (isset($_POST['update'])) {
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    mysqli_query($conn, "UPDATE pesanan SET status='$status' WHERE id=$id");
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Update Status - LaundryTrack</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow-sm mx-auto" style="max-width: 450px;">
        <div class="card-header bg-primary text-white fw-bold">Update Status Cucian</div>
        <div class="card-body">
            <p>Pelanggan: <strong><?= htmlspecialchars($data['nama_pelanggan']) ?></strong></p>
            <p>Layanan: <strong><?= htmlspecialchars($data['layanan']) ?> (<?= $data['berat'] ?> kg)</strong></p>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Pilih Status Baru</label>
                    <select name="status" class="form-select">
                        <?php
                        $statuses = ['Antri', 'Dicuci', 'Disetrika', 'Selesai', 'Diambil'];
                        foreach ($statuses as $s):
                        ?>
                            <option value="<?= $s ?>" <?= $data['status'] == $s ? 'selected' : '' ?>><?= $s ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="d-flex justify-content-between">
                    <a href="index.php" class="btn btn-secondary">Kembali</a>
                    <button type="submit" name="update" class="btn btn-primary">Simpan Status</button>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>