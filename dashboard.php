<?php
include "auth.php";
include "header.php";
?>
<section class="content">
    <h1 class="page-title">Dashboard</h1>
    <p class="page-subtitle">Selamat datang, <b><?php echo htmlspecialchars($_SESSION['nama_lengkap']); ?></b>.</p>

    <div class="cards">
        <a href="profile.php" class="card">
            <h3>Profil Saya</h3>
            <p>Data diri dan informasi singkat tentang saya.</p>
        </a>
        <a href="bahasa.php" class="card">
            <h3>Bahasa / Skill</h3>
            <p>Bahasa pemrograman dan teknologi yang saya kuasai.</p>
        </a>
        <a href="piagam.php" class="card">
            <h3>Piagam / Sertifikat</h3>
            <p>Daftar piagam, sertifikat, atau prestasi yang pernah saya raih.</p>
        </a>
    </div>
</section>
<?php include "footer.php"; ?>
