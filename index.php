<?php
require_once 'config/koneksi.php';

$query = "SELECT * FROM tb_absensi ORDER BY id DESC";
$result = $conn->query($query);

if (!$result) {
  die("Query gagal: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Absensi Siswa</title>
  
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
  
  <style>
    :root {
      --primary-gradient: linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%);
      --soft-bg: #f8f9fc;
    }

    body { 
      background-color: var(--soft-bg); 
      font-family: 'Plus Jakarta Sans', sans-serif;
      color: #2b2d42;
      overflow-x: hidden;
    }

    .container { margin-top: 60px; margin-bottom: 60px; }

    .main-card { 
      border: none; 
      border-radius: 24px; 
      box-shadow: 0 20px 40px rgba(0,0,0,0.04); 
      overflow: hidden;
      background: #ffffff;
    }

    .custom-header {
      background: var(--primary-gradient);
      padding: 35px 40px;
      border: none;
    }

    .table-responsive {
      overflow: hidden !important;
      border: none !important;
    }

    .table { margin-bottom: 0; border: none !important; }
    
    .table thead th {
      background-color: #fcfcfd;
      padding: 20px;
      font-size: 0.75rem;
      text-transform: uppercase;
      font-weight: 700;
      color: #8d99ae;
      border-top: none;
      border-bottom: 1px solid #f1f3f9;
    }

    .table tbody td {
      padding: 20px;
      border-bottom: 1px solid #f1f3f9;
      font-size: 0.95rem;
    }

    .table tbody tr:last-child td {
      border-bottom: none !important;
    }

    .avatar-sm {
      width: 40px; height: 40px;
      background: #edf2ff; color: #4361ee;
      display: flex; align-items: center; justify-content: center;
      border-radius: 12px; font-weight: bold;
    }

    .badge-soft {
      padding: 8px 16px; border-radius: 10px;
      font-weight: 600; font-size: 0.8rem;
    }
    .badge-hadir { background-color: #e2f9f0; color: #1f946d; }
    .badge-izin { background-color: #e0f2fe; color: #0369a1; }
    .badge-sakit { background-color: #fff9db; color: #856404; }
    .badge-alpha { background-color: #fff1f2; color: #be123c; }

    .btn-action {
      width: 38px; height: 38px;
      display: inline-flex; align-items: center; justify-content: center;
      border-radius: 12px; transition: 0.3s; border: none;
    }
    .btn-edit { background-color: #fff8e1; color: #ff8f00; }
    .btn-delete { background-color: #ffebee; color: #f44336; }

    .btn-add {
      background: rgba(255,255,255,0.2);
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255,255,255,0.3);
      color: white; padding: 10px 24px; border-radius: 14px;
    }

    .card-footer {
      background-color: #ffffff !important;
      border: none !important;
      padding: 30px 40px;
      margin-top: -1px;
    }
  </style>
</head>
<body>

<div class="container">
  <div class="main-card card">
    <div class="custom-header d-flex justify-content-between align-items-center">
      <div class="header-title">
        <h4 class="mb-0 fw-bold text-white"><i class="bi bi-grid-1x2-fill me-2"></i> Presensi Siswa</h4>
        <span class="header-subtitle">Manajemen kehadiran harian sekolah</span>
      </div>
      <a href="tambah.php" class="btn btn-add fw-bold">
        <i class="bi bi-plus-lg me-2"></i> Entri Data
      </a>
    </div>
    
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table align-middle">
          <thead>
            <tr>
              <th class="ps-4 text-center">#</th>
              <th>Nama Siswa</th>
              <th>Kelas</th>
              <th>Status</th>
              <th>Waktu</th>
              <th class="text-center pe-4">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $no = 1;
            if ($result && $result->num_rows > 0):
              while ($row = $result->fetch_assoc()):
                $status = $row['status'] ?? $row['keterangan'] ?? 'Alpha';
                $badgeClass = "badge-alpha";
                if ($status == "Hadir") $badgeClass = "badge-hadir";
                elseif ($status == "Izin") $badgeClass = "badge-izin";
                elseif ($status == "Sakit") $badgeClass = "badge-sakit";
            ?>
              <tr>
                <td class="ps-4 text-center text-muted fw-bold"><?= $no++; ?></td>
                <td>
                  <div class="d-flex align-items-center">
                    <div class="avatar-sm me-3"><?= strtoupper(substr($row['nama_siswa'], 0, 1)); ?></div>
                    <div class="fw-bold text-dark"><?= htmlspecialchars($row['nama_siswa']); ?></div>
                  </div>
                </td>
                <td><span class="badge bg-light text-dark rounded-pill px-3"><?= htmlspecialchars($row['kelas'] ?? '-'); ?></span></td>
                <td>
                  <span class="badge-soft <?= $badgeClass; ?>">
                    <i class="bi bi-dot fs-5 align-middle"></i> <?= htmlspecialchars($status); ?>
                  </span>
                </td>
                <td>
                  <div class="text-dark small fw-bold"><?= date('d M Y', strtotime($row['tanggal'])); ?></div>
                </td>
                <td class="text-center pe-4">
                  <!-- ID tetap digunakan di link agar fitur edit/hapus jalan -->
                  <a href="edit.php?id=<?= $row['id']; ?>" class="btn-action btn-edit me-1"><i class="bi bi-pencil-fill"></i></a>
                  <a href="hapus.php?id=<?= $row['id']; ?>" class="btn-action btn-delete" onclick="return confirm('Hapus data?')"><i class="bi bi-trash3-fill"></i></a>
                </td>
              </tr>
            <?php endwhile; else: ?>
              <tr>
                <td colspan="6" class="text-center py-5">
                  <p class="text-muted fw-semibold">Tidak ada data.</p>
                </td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
    
    <div class="card-footer d-flex justify-content-between align-items-center">
      <p class="mb-0 text-muted small">Total: <strong><?= $result ? $result->num_rows : 0; ?></strong> Siswa</p>
      <div class="small text-muted fw-bold">Sistem Absensi v2.0</div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>