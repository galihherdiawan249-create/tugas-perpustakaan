<?php
require_once "koneksi.php";

$id = 0;
if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
}

$sql = "SELECT * FROM anggota WHERE id = " . $id;
$hasil = mysqli_query($koneksi, $sql);
$anggota = mysqli_fetch_assoc($hasil);

$status = isset($_GET["status"]) ? $_GET["status"] : "";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Update Anggota Perpustakaan</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        h1 { color: #1f3864; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input[type="text"], select, textarea { width: 350px; padding: 6px; }
        button { margin-top: 16px; padding: 8px 20px; }
        .sukses { background: #e6f4ea; border-left: 5px solid #2e7d32; padding: 10px; width: 350px; color: #2e7d32; }
    </style>
</head>
<body>
    <h1>Update Anggota Perpustakaan</h1>

    <?php if ($status === "sukses") { ?>
        <p class="sukses">Update data anggota berhasil disimpan.</p>
        <a href="data.php">
            <button type="button">Lihat Data Anggota</button>
        </a>
    <?php } ?>

    <?php if (!$anggota) { ?>
        <p>Data anggota tidak ditemukan.</p>
        <a href="data.php">Kembali ke data</a>
    <?php } else { ?>
        <form action="proses_edit.php" method="post">
            <input type="hidden" name="id" value="<?php echo (int) $anggota['id']; ?>">

            <label for="no_anggota">Nomor Anggota</label>
            <input type="text" id="no_anggota" name="no_anggota" value="<?php echo htmlspecialchars($anggota['no_anggota']); ?>">

            <label for="nama_lengkap">Nama Lengkap</label>
            <input type="text" id="nama_lengkap" name="nama_lengkap" value="<?php echo htmlspecialchars($anggota['nama_lengkap']); ?>">

            <label for="email">Email</label>
            <input type="text" id="email" name="email" value="<?php echo htmlspecialchars($anggota['email']); ?>">

            <label for="no_hp">Nomor HP</label>
            <input type="text" id="no_hp" name="no_hp" value="<?php echo htmlspecialchars($anggota['no_hp']); ?>">

            <label for="jenis_anggota">Jenis Anggota</label>
            <select id="jenis_anggota" name="jenis_anggota">
                <option value="">-- Pilih Jenis Anggota --</option>
                <option value="Mahasiswa" <?php echo ($anggota['jenis_anggota'] === 'Mahasiswa') ? 'selected' : ''; ?>>Mahasiswa</option>
                <option value="Dosen" <?php echo ($anggota['jenis_anggota'] === 'Dosen') ? 'selected' : ''; ?>>Dosen</option>
                <option value="Tenaga Kependidikan" <?php echo ($anggota['jenis_anggota'] === 'Tenaga Kependidikan') ? 'selected' : ''; ?>>Tenaga Kependidikan</option>
            </select>

            <label for="alamat">Alamat</label>
            <textarea id="alamat" name="alamat" rows="4"><?php echo htmlspecialchars($anggota['alamat']); ?></textarea>

            <br>
            <button type="submit">Update</button>
        </form>
    <?php } ?>
</body>
</html>