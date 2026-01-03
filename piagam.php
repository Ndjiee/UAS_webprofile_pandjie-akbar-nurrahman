<?php
require_once "config/koneksi.php";
include "header.php";

$action = $_GET['action'] ?? '';
$action = strtolower(trim($action));

function is_logged_in(): bool {
    return !empty($_SESSION['login']) && $_SESSION['login'] === true;
}

function require_login(): void {
    include "auth.php";
}

$msg = $_GET['msg'] ?? '';
$err = '';



if (in_array($action, ['add', 'edit', 'delete'], true)) {
    require_login();

    if ($action === 'delete') {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
            if ($id > 0) {
                mysqli_query($conn, "DELETE FROM piagam WHERE id={$id} LIMIT 1");
                header("Location: piagam.php?msg=" . urlencode("Piagam/sertifikat berhasil dihapus."));
                exit;
            }
        }
        header("Location: piagam.php?msg=" . urlencode("Permintaan hapus tidak valid."));
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nama = mysqli_real_escape_string($conn, $_POST['nama_piagam'] ?? '');
        $tahun = mysqli_real_escape_string($conn, $_POST['tahun'] ?? '');
        $penyelenggara = mysqli_real_escape_string($conn, $_POST['penyelenggara'] ?? '');
        $ket = mysqli_real_escape_string($conn, $_POST['keterangan'] ?? '');

        if (trim($nama) === '' || trim($tahun) === '') {
            $err = 'Nama piagam dan tahun wajib diisi.';
        } elseif (!preg_match('/^\d{4}$/', $tahun)) {
            $err = 'Tahun harus 4 digit (contoh: 2024).';
        } else {
            if ($action === 'add') {
                $sql = "INSERT INTO piagam (nama_piagam, tahun, penyelenggara, keterangan) VALUES ('$nama', '$tahun', '$penyelenggara', '$ket')";
                mysqli_query($conn, $sql);
                header("Location: piagam.php?msg=" . urlencode("Piagam/sertifikat berhasil ditambahkan."));
                exit;
            }
            if ($action === 'edit') {
                $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
                if ($id > 0) {
                    $sql = "UPDATE piagam SET nama_piagam='$nama', tahun='$tahun', penyelenggara='$penyelenggara', keterangan='$ket' WHERE id={$id} LIMIT 1";
                    mysqli_query($conn, $sql);
                    header("Location: piagam.php?msg=" . urlencode("Piagam/sertifikat berhasil diperbarui."));
                    exit;
                }
                $err = 'ID tidak valid.';
            }
        }
    }
}


$res = mysqli_query($conn, "SELECT * FROM piagam ORDER BY tahun DESC, id DESC");

$edit_row = null;
if ($action === 'edit' && is_logged_in()) {
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    if ($id > 0) {
        $q = mysqli_query($conn, "SELECT * FROM piagam WHERE id={$id} LIMIT 1");
        if ($q && mysqli_num_rows($q) === 1) {
            $edit_row = mysqli_fetch_assoc($q);
        } else {
            $action = '';
            $msg = 'Data tidak ditemukan.';
        }
    } else {
        $action = '';
        $msg = 'ID tidak valid.';
    }
}
?>

<section class="content">
    <div class="page-head">
        <div>
            <h1 class="page-title">Piagam / Sertifikat</h1>
            <p class="page-subtitle">Daftar piagam, sertifikat, atau prestasi yang pernah saya raih.</p>
        </div>

        <div class="page-actions">
            <?php if (is_logged_in()): ?>
                <a class="btn btn-secondary" href="piagam.php?action=add">+ Tambah Piagam</a>
            <?php else: ?>
                <a class="btn btn-secondary" href="index.php?return=<?php echo urlencode('piagam.php?action=add'); ?>">Login untuk edit</a>
            <?php endif; ?>
        </div>
    </div>

    <?php if (!empty($msg)): ?>
        <div class="notice"><?php echo htmlspecialchars($msg); ?></div>
    <?php endif; ?>
    <?php if (!empty($err)): ?>
        <div class="notice notice-danger"><?php echo htmlspecialchars($err); ?></div>
    <?php endif; ?>

    <?php if (in_array($action, ['add','edit'], true) && is_logged_in()): ?>
        <?php
            $is_edit = ($action === 'edit');
            $val_nama = $is_edit ? ($edit_row['nama_piagam'] ?? '') : '';
            $val_tahun = $is_edit ? ($edit_row['tahun'] ?? '') : '';
            $val_peny = $is_edit ? ($edit_row['penyelenggara'] ?? '') : '';
            $val_ket = $is_edit ? ($edit_row['keterangan'] ?? '') : '';
        ?>

        <div class="form-card">
            <h3 class="form-title"><?php echo $is_edit ? 'Edit Piagam/Sertifikat' : 'Tambah Piagam/Sertifikat'; ?></h3>
            <form method="post" class="form-grid">
                <div class="form-field full">
                    <label>Nama Piagam / Sertifikat <span class="req">*</span></label>
                    <input type="text" name="nama_piagam" value="<?php echo htmlspecialchars($val_nama); ?>" required>
                </div>
                <div class="form-field">
                    <label>Tahun <span class="req">*</span></label>
                    <input type="text" name="tahun" value="<?php echo htmlspecialchars($val_tahun); ?>" placeholder="2024" maxlength="4" required>
                </div>
                <div class="form-field">
                    <label>Penyelenggara</label>
                    <input type="text" name="penyelenggara" value="<?php echo htmlspecialchars($val_peny); ?>" placeholder="Opsional...">
                </div>
                <div class="form-field full">
                    <label>Keterangan</label>
                    <textarea name="keterangan" rows="3" placeholder="Opsional..."><?php echo htmlspecialchars($val_ket); ?></textarea>
                </div>

                <div class="form-actions full">
                    <a class="btn btn-ghost" href="piagam.php">Batal</a>
                    <button class="btn btn-primary" type="submit"><?php echo $is_edit ? 'Simpan Perubahan' : 'Tambah'; ?></button>
                </div>
            </form>
        </div>
    <?php endif; ?>

    <div class="table-wrapper">
        <table class="data-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Piagam / Sertifikat</th>
                    <th>Tahun</th>
                    <th>Penyelenggara</th>
                    <th>Keterangan</th>
                    <?php if (is_logged_in()): ?>
                        <th width="140">Aksi</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($res && mysqli_num_rows($res) > 0) {
                    $no = 1;
                    while ($row = mysqli_fetch_assoc($res)) {
                        echo "<tr>";
                        echo "<td>" . $no++ . "</td>";
                        echo "<td>" . htmlspecialchars($row['nama_piagam']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['tahun']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['penyelenggara']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['keterangan']) . "</td>";

                        if (is_logged_in()) {
                            $id = (int)$row['id'];
                            echo "<td>";
                            echo "<a class='btn-mini' href='piagam.php?action=edit&id={$id}'>Edit</a>";
                            echo "<form method='post' action='piagam.php?action=delete' class='inline-form' onsubmit=\"return confirm('Hapus data ini?');\">";
                            echo "<input type='hidden' name='id' value='{$id}'>";
                            echo "<button type='submit' class='btn-mini danger'>Hapus</button>";
                            echo "</form>";
                            echo "</td>";
                        }

                        echo "</tr>";
                    }
                } else {
                    $colspan = is_logged_in() ? 6 : 5;
                    echo "<tr><td colspan='{$colspan}' class='empty-row'>Belum ada data piagam / sertifikat.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</section>

<?php include "footer.php"; ?>
