<?php
include 'koneksi.php';
// upload dir
$upload_dir = __DIR__ . '/assets/img/';
// handle create
if (isset($_POST['tambah'])) {
    $nama = esc($_POST['nama']);
    $jabatan = esc($_POST['jabatan']);
    $deskripsi = esc($_POST['deskripsi']);
    $foto_name = null;
    if (!empty($_FILES['foto']['name'])) {
        $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $foto_name = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/','', $_FILES['foto']['name']);
        move_uploaded_file($_FILES['foto']['tmp_name'], $upload_dir . $foto_name);
    }
    $sql = "INSERT INTO personil (nama,jabatan,foto,deskripsi) VALUES ('{$nama}','{$jabatan}','{$foto_name}','{$deskripsi}')";
    mysqli_query($koneksi, $sql);
    header('Location: admin_personil.php');
    exit;
}
// handle update
if (isset($_POST['ubah'])) {
    $id = (int)$_POST['id'];
    $nama = esc($_POST['nama']);
    $jabatan = esc($_POST['jabatan']);
    $deskripsi = esc($_POST['deskripsi']);
    $row = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT foto FROM personil WHERE id={$id}"));
    $foto_name = $row['foto'];
    if (!empty($_FILES['foto']['name'])) {
        // delete old if exists
        if ($foto_name && file_exists($upload_dir.$foto_name)) unlink($upload_dir.$foto_name);
        $foto_name = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/','', $_FILES['foto']['name']);
        move_uploaded_file($_FILES['foto']['tmp_name'], $upload_dir . $foto_name);
    }
    $sql = "UPDATE personil SET nama='$nama', jabatan='$jabatan', deskripsi='$deskripsi', foto='{$foto_name}' WHERE id={$id}";
    mysqli_query($koneksi, $sql);
    header('Location: admin_personil.php');
    exit;
}
// handle delete
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $r = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT foto FROM personil WHERE id={$id}"));
    if ($r && $r['foto'] && file_exists($upload_dir.$r['foto'])) unlink($upload_dir.$r['foto']);
    mysqli_query($koneksi, "DELETE FROM personil WHERE id={$id}");
    header('Location: admin_personil.php');
    exit;
}
// fetch data for list
$data = mysqli_query($koneksi, "SELECT * FROM personil ORDER BY id DESC");
?>

<!DOCTYPE html>

<html lang="id">

<head>

<meta charset="utf-8">

<meta name="viewport" content="width=device-width,initial-scale=1">

<title>Admin - Personil</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<nav class="nav">
  <div class="brand">Admin - Personil</div>
  <div class="nav-right">
    <a href="index.php" class="btn small ghost">Lihat Situs</a>
    <button id="themeToggle2" class="btn ghost">Dark</button>
  </div>
</nav>
<main class="container">
  <section class="panel">
    <h2>Tambah Personil</h2>
    <form method="post" enctype="multipart/form-data" class="form-grid">
      <input type="text" name="nama" placeholder="Nama" required>
      <input type="text" name="jabatan" placeholder="Jabatan" required>
      <input type="file" name="foto" accept="image/*">
      <textarea name="deskripsi" placeholder="Deskripsi singkat" rows="3"></textarea>
      <div>
        <button type="submit" name="tambah">Simpan</button>
      </div>
    </form>
  </section>

  <section class="panel">
    <h2>Data Personil</h2>
    <table>
      <thead>
        <tr><th>ID</th><th>Foto</th><th>Nama</th><th>Jabatan</th><th>Deskripsi</th><th>Aksi</th></tr>
      </thead>
      <tbody>
      <?php while($r = mysqli_fetch_assoc($data)) {
        $foto = $r['foto'] ? 'assets/img/'.htmlspecialchars($r['foto']) : 'assets/img/placeholder.png';
        echo "<tr>";
        echo "<td>{$r['id']}</td>";
        echo "<td><img src='{$foto}' style='width:64px;height:64px;object-fit:cover;border-radius:8px'></td>";
        echo "<td>".htmlspecialchars($r['nama'])."</td>";
        echo "<td>".htmlspecialchars($r['jabatan'])."</td>";
        echo "<td>".htmlspecialchars(substr($r['deskripsi'],0,80))."</td>";
        echo "<td>";
        echo "<a href='admin_personil.php?edit={$r['id']}'>Edit</a> | ";
        echo "<a href='?hapus={$r['id']}' onclick=\"return confirm('Hapus data?')\">Hapus</a>";
        echo "</td>";
        echo "</tr>";
      } ?>
      </tbody>
    </table>
  </section>

<?php if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $one = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM personil WHERE id={$id}"));
    if ($one) {
?>
<section class="panel">
  <h2>Ubah Personil (ID: <?php echo $one['id']; ?>)</h2>
  <form method="post" enctype="multipart/form-data" class="form-grid">
    <input type="hidden" name="id" value="<?php echo $one['id']; ?>">
    <input type="text" name="nama" value="<?php echo htmlspecialchars($one['nama']); ?>" required>
    <input type="text" name="jabatan" value="<?php echo htmlspecialchars($one['jabatan']); ?>" required>
    <input type="file" name="foto" accept="image/*">
    <textarea name="deskripsi" rows="3"><?php echo htmlspecialchars($one['deskripsi']); ?></textarea>
    <div>
      <button type="submit" name="ubah">Simpan Perubahan</button>
    </div>
  </form>
</section>
<?php } } ?>

</main>
<script src='assets/js/script.js'></script>
</body>
</html>