<?php
include "header.php";


$photo_rel ="assets/image/PANDJIE.jpeg";
?>
<section class="content">
    <h1 class="page-title">Profil Saya</h1>

    <div class="profile-container">
        <div class="profile-photo">
            <img src="<?= $photo_rel; ?>" alt="Foto Profil" class="profile-img">
        </div>

        <div class="profile-info">
            <h2>Pandjie Akbar Nur Rahman</h2>
            <p><b>Fakultas:</b> TEKNIK INFORMATIKA </p>
            <p><b>Universitas:</b> Universitas Dian Nuswantoro</p>

            <h3>Tentang Saya</h3>
            <p>
                Saya Adalah Mahasiswa Teknik informatika yang bedidikasi dan walaupun sya masih kurang mampu untuk memahami 
                algoritman percodingan saya tetap mencoba untuk belajar dan maju
            </p>

            <h3>Kemampuan / Skill</h3>
            <ul>
                <li>SQL & Basis Data</li>
                <li>PHP</li>
                <li>JavaScript</li>
                <li>HTML</li>
                <li>CSS</li>
            </ul>
        </div>
    </div>
</section>
<?php include "footer.php"; ?>
