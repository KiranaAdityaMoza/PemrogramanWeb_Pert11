<?php
include 'koneksi.php';

// 1. PROSES TAMBAH (Create)
if (isset($_POST['tambah'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $npm  = mysqli_real_escape_string($conn, $_POST['npm']);
    mysqli_query($conn, "INSERT INTO mahasiswa (nama, npm) VALUES ('$nama', '$npm')");
    header("Location: index.php");
    exit;
}

// 2. PROSES HAPUS (Delete)
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM mahasiswa WHERE id=$id");
    header("Location: index.php");
    exit;
}

// --- BAGIAN UPDATE (LOGIKA) ---
$update_mode = false;
$id_edit = "";
$nama_edit = "";
$npm_edit = "";

// A. Ambil data lama ketika tombol "Edit" di tabel diklik
if (isset($_GET['edit'])) {
    $update_mode = true;
    $id = (int) $_GET['edit'];
    $result = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE id=$id");
    $row_edit = mysqli_fetch_assoc($result);
    
    $id_edit = $row_edit['id'];
    $nama_edit = $row_edit['nama'];
    $npm_edit = $row_edit['npm'];
}

// B. Proses Simpan Perubahan (Update)
if (isset($_POST['update'])) {
    $id = (int) $_POST['id'];
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $npm  = mysqli_real_escape_string($conn, $_POST['npm']);
    
    mysqli_query($conn, "UPDATE mahasiswa SET nama='$nama', npm='$npm' WHERE id=$id");
    header("Location: index.php");
    exit;
}

$data = mysqli_query($conn, "SELECT * FROM mahasiswa ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>CRUD Mahasiswa</title>
</head>
<body>
    <h2>Data Mahasiswa</h2>

    <h3><?= $update_mode ? "Edit Data" : "Tambah Data" ?></h3>
    <form method="POST">
        <input type="hidden" name="id" value="<?= $id_edit ?>">
        Nama: <input type="text" name="nama" value="<?= $nama_edit ?>" required>
        NPM: <input type="text" name="npm" value="<?= $npm_edit ?>" required>
        
        <?php if ($update_mode): ?>
            <button type="submit" name="update">Simpan Perubahan</button>
            <button type="button" onclick="window.location.href='index.php'">Batal</button>
        <?php else: ?>
            <button type="submit" name="tambah">Tambah</button>
        <?php endif; ?>
    </form>
    <br>

    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>NPM</th>
            <th>Aksi</th>
        </tr>
        <?php $no = 1; while ($row = mysqli_fetch_assoc($data)): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($row['nama']) ?></td>
            <td><?= htmlspecialchars($row['npm']) ?></td>
            <td>
                <a href="?edit=<?= $row['id'] ?>">Edit</a> | 
                <a href="?hapus=<?= $row['id'] ?>" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>