<?php
require_once 'config/koneksi.php';

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM tb_absensi WHERE id='$id'");
$data = $result->fetch_assoc();

if (!$data) {
    header("Location: index.php");
    exit;
}

if (isset($_POST['update'])) {
    $nama  = $conn->real_escape_string($_POST['nama_siswa']);
    $kelas = $conn->real_escape_string($_POST['kelas']);
    $status = $_POST['status']; 
    $tgl   = $_POST['tanggal'];

    $query = "UPDATE tb_absensi SET 
              nama_siswa = '$nama', 
              kelas = '$kelas', 
              status = '$status', 
              tanggal = '$tgl' 
              WHERE id = '$id'";

    if ($conn->query($query)) {
        header("Location: index.php");
        exit;
    } else {
        $error_msg = "Gagal update data: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Absensi - Modern System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        body { 
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .card { 
            border: none; 
            border-radius: 20px; 
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            backdrop-filter: blur(5px);
            background: rgba(255, 255, 255, 0.9);
        }
        .card-header { 
            border-radius: 20px 20px 0 0 !important; 
            background: linear-gradient(45deg, #ff9a00, #ffc107);
            border: none;
        }
        .form-label { font-size: 0.9rem; color: #555; }
        .form-control, .form-select {
            border-radius: 10px;
            padding: 12px 15px;
            border: 1px solid #dee2e6;
            transition: all 0.3s;
        }
        .form-control:focus, .form-select:focus {
            box-shadow: 0 0 0 0.25rem rgba(255, 193, 7, 0.25);
            border-color: #ffc107;
        }
        .input-group-text {
            background-color: transparent;
            border-radius: 10px 0 0 10px;
            color: #ff9a00;
        }
        .btn-update {
            background: linear-gradient(45deg, #ff9a00, #ffc107);
            border: none;
            color: #fff;
            padding: 12px;
            border-radius: 10px;
            font-weight: bold;
            transition: 0.3s;
        }
        .btn-update:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(255, 154, 0, 0.4);
            color: #fff;
        }
        .btn-cancel {
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
        }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">

            <?php if (isset($error_msg)): ?>
                <div class="alert alert-danger border-0 shadow-sm rounded-4"><?= $error_msg; ?></div>
            <?php endif; ?>

            <div class="card">
                <div class="card-header py-4 text-center">
                    <h4 class="mb-0 text-white fw-bold">
                        <i class="bi bi-pencil-fill me-2"></i> Edit Absensi
                    </h4>
                    <p class="text-white-50 small mb-0 mt-1">Perbarui informasi kehadiran siswa</p>
                </div>
                <div class="card-body p-4 p-md-5">
                    <form method="POST">
                        
                        <!-- Input Nama -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Lengkap Siswa</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-person"></i></span>
                                <input type="text" name="nama_siswa" class="form-control" 
                                       placeholder="Masukkan nama..." value="<?= htmlspecialchars($data['nama_siswa']); ?>" required>
                            </div>
                        </div>

                        <!-- Input Kelas -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Kelas</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-door-closed"></i></span>
                                <input type="text" name="kelas" class="form-control" 
                                       placeholder="Contoh: XII RPL 1" value="<?= htmlspecialchars($data['kelas'] ?? ''); ?>" required>
                            </div>
                        </div>

                        <div class="row">
                            <!-- Input Status -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Status Kehadiran</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-check2-circle"></i></span>
                                    <select name="status" class="form-select" required>
                                        <?php $current_status = $data['status'] ?? $data['keterangan'] ?? ''; ?>
                                        <option value="Hadir" <?= $current_status == 'Hadir' ? 'selected' : ''; ?>>Hadir</option>
                                        <option value="Izin" <?= $current_status == 'Izin' ? 'selected' : ''; ?>>Izin</option>
                                        <option value="Sakit" <?= $current_status == 'Sakit' ? 'selected' : ''; ?>>Sakit</option>
                                        <option value="Alpha" <?= $current_status == 'Alpha' ? 'selected' : ''; ?>>Alpha</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Input Tanggal -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Tanggal</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-calendar-event"></i></span>
                                    <input type="date" name="tanggal" class="form-control" 
                                           value="<?= $data['tanggal']; ?>" required>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4 opacity-50">

                        <div class="d-grid gap-3 mt-2">
                            <button type="submit" name="update" class="btn btn-update shadow-sm">
                                <i class="bi bi-save me-2"></i>Simpan Perubahan
                            </button>
                            <a href="index.php" class="btn btn-light btn-cancel border shadow-sm">
                                <i class="bi bi-arrow-left me-2"></i>Kembali ke Daftar
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <p class="text-center text-muted mt-4 small">
                © <?= date('Y'); ?> E-Absensi System • v1.0
            </p>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>