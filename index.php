<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Profil Personil</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<nav class="nav">
  <div class="brand">Profil Personil</div>
  <div class="nav-right">
    <a href="admin_personil.php" class="btn small">Admin</a>
    <button id="themeToggle" class="btn ghost">Dark</button>
  </div>
</nav>

<header class="hero">
  <div class="hero-inner">
    <h1>Team & Personil</h1>
    <p>Personil Dan team.</p>
  </div>
</header>

<main class="container">
  <section class="card-wrapper">
  <?php
    $res = mysqli_query($koneksi, "SELECT * FROM personil ORDER BY id DESC");
    while($p = mysqli_fetch_assoc($res)) {
        $foto = $p['foto'] ? 'assets/img/'.htmlspecialchars($p['foto']) : 'assets/img/placeholder.png';
        $nama = htmlspecialchars($p['nama']);
        $jab = htmlspecialchars($p['jabatan']);
        $desc = htmlspecialchars($p['deskripsi']);
        echo "<article class='card'>";
        echo "<div class='avatar'><img src='$foto' alt='{$nama}'></div>";
        echo "<h2>$nama</h2>";
        echo "<p class='muted'>$jab</p>";
        echo "<p class='desc'>".($desc?:'Tidak ada deskripsi')."</p>";
        echo "</article>";
    }
  ?>
  </section>
</main>

<footer class='footer'>
  <p>&copy; <?php echo date('Y'); ?> Muhammad Garin Ramadhan 2024081050.</p>
</footer>

<script src='assets/js/script.js'></script>
</body>
</html>