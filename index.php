<?php
require_once 'config/koneksi.php';

// Cek koneksi
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Proses tambah data
if (isset($_POST['simpan'])) {
    $nama   = $_POST['nama_siswa'];
    $tanggal= $_POST['tanggal'];
    $status = $_POST['status'];
    $kelas  = $_POST['kelas'];

    $queryInsert = "INSERT INTO tb_absensi (nama_siswa, tanggal, status, kelas) 
                    VALUES ('$nama', '$tanggal', '$status', '$kelas')";

    if ($conn->query($queryInsert)) {
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
}

// Ambil data
$query = "SELECT * FROM tb_absensi ORDER BY id DESC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Absensi</title>
    <style>
        body { font-family: Arial; }
        form { margin-bottom: 20px; }
        input, select { padding: 6px; margin: 5px; }
        button { padding: 6px 10px; }

        table {
            border-collapse: collapse;
            width: 100%;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 8px;
        }
        th {
            background-color: #f4f4f4;
        }
    </style>
</head>
<body>

<h2>Input Absensi</h2>

<form method="POST">
    <input type="text" name="nama_siswa" placeholder="Nama siswa" required>
    <input type="text" name="kelas" placeholder="Kelas" required>
    <input type="date" name="tanggal" required>

    <select name="status" required>
        <option value="">-- Pilih Status --</option>
        <option value="Hadir">Hadir</option>
        <option value="Izin">Izin</option>
        <option value="Sakit">Sakit</option>
        <option value="Alpha">Alpha</option>
    </select>

    <button type="submit" name="simpan">Simpan</button>
</form>

<h2>Data Absensi</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>Kelas</th>
        <th>Tanggal</th>
        <th>Status</th>
    </tr>

    <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['id']) ?></td>
                <td><?= htmlspecialchars($row['nama_siswa']) ?></td>
                <td><?= htmlspecialchars($row['kelas']) ?></td>
                <td><?= htmlspecialchars($row['tanggal']) ?></td>
                <td><?= htmlspecialchars($row['status']) ?></td>
            </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr>
            <td colspan="5">Data tidak ditemukan</td>
        </tr>
    <?php endif; ?>

</table>

</body>
</html>