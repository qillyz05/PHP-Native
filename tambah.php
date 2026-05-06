<?php
require_once 'config/koneksi.php';

if (isset($_POST['simpan'])) {
    $nama   = $conn->real_escape_string($_POST['nama_siswa']);
    $kelas  = $conn->real_escape_string($_POST['kelas']);
    $status = $_POST['keterangan']; 
    $tgl    = $_POST['tanggal'];

    // Pastikan nama kolom 'status' sesuai dengan database kamu
    $query = "INSERT INTO tb_absensi (nama_siswa, kelas, status, tanggal) 
              VALUES ('$nama', '$kelas', '$status', '$tgl')";

    if ($conn->query($query)) {
        header("Location: index.php");
        exit;
    } else {
        $error_msg = "Gagal menyimpan data: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Absensi - Modern System</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        body { 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .card { 
            border: none; 
            border-radius: 25px; 
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
        }
        .card-header { 
            border-radius: 25px 25px 0 0 !important; 
            background: linear-gradient(45deg, #4e54c8, #8f94fb);
            border: none;
            padding: 30px;
        }
        .form-label { font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px; color: #555; }
        .form-control, .form-select {
            border-radius: 12px;
            padding: 12px 15px;
            border: 1px solid #e0e0e0;
            background-color: #f8f9fa;
            transition: all 0.3s ease;
        }
        .form-control:focus, .form-select:focus {
            box-shadow: 0 0 0 0.25rem rgba(110, 126, 234, 0.25);
            border-color: #667eea;
            background-color: #fff;
        }
        .input-group-text {
            background-color: transparent;
            border-radius: 12px 0 0 12px;
            color: #667eea;
            border-right: none;
        }
        .form-control { border-left: none; }
        .btn-save {
            background: linear-gradient(45deg, #4e54c8, #8f94fb);
            border: none;
            color: #fff;
            padding: 14px;
            border-radius: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.4s;
        }
        .btn-save:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(78, 84, 200, 0.4);
            color: #fff;
        }
        .btn-back {
            border-radius: 12px;
            padding: 12px;
            font-weight: 600;
            transition: all 0.3s;
        }
        .icon-circle {
            width: 50px;
            height: 50px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
        }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">

            <?php if (isset($error_msg)): ?>
                <div class="alert alert-danger border-0 shadow-sm rounded-4 animate__animated animate__shakeX">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= $error_msg; ?>
                </div>
            <?php endif; ?>

            <div class="card">
                <div class="card-header text-center">
                    <div class="icon-circle">
                        <i class="bi bi-person-plus-fill text-white fs-3"></i>
                    </div>
                    <h4 class="mb-0 text-white fw-bold">Tambah Absensi</h4>
                    <p class="text-white-50 small mb-0 mt-1">Silahkan isi data kehadiran siswa di bawah ini</p>
                </div>
                <div class="card-body p-4 p-md-5">
                    <form method="POST">
                        
                        <!-- Nama Siswa -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">Nama Lengkap</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-person"></i></span>
                                <input type="text" name="nama_siswa" class="form-control" 
                                       placeholder="Nama lengkap siswa" required>
                            </div>
                        </div>

                        <!-- Kelas -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">Kelas</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-building"></i></span>
                                <input type="text" name="kelas" class="form-control" 
                                       placeholder="Contoh: XII RPL 1" required>
                            </div>
                        </div>

                        <div class="row">
                            <!-- Keterangan -->
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-bold">Status</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-bookmark-check"></i></span>
                                    <select name="keterangan" class="form-select" required>
                                        <option value="" selected disabled>Pilih</option>
                                        <option value="Hadir">Hadir</option>
                                        <option value="Izin">Izin</option>
                                        <option value="Sakit">Sakit</option>
                                        <option value="Alpha">Alpha</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Tanggal -->
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-bold">Tanggal</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-calendar3"></i></span>
                                    <input type="date" name="tanggal" class="form-control" 
                                           value="<?= date('Y-m-d'); ?>" required>
                                </div>
                            </div>
                        </div>

                        <div class="d-grid gap-3 mt-3">
                            <button type="submit" name="simpan" class="btn btn-save shadow-sm">
                                <i class="bi bi-check-circle me-2"></i>Simpan Data
                            </button>
                            <a href="index.php" class="btn btn-light btn-back border shadow-sm text-muted">
                                <i class="bi bi-arrow-left me-2"></i>Batal & Kembali
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <p class="text-center text-white-50 mt-4 small fw-light">
                Manajemen Absensi Digital © <?= date('Y'); ?>
            </p>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>