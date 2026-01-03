<?php
require_once "config/koneksi.php";
include "header.php";

// Halaman ini bisa dilihat publik.
// Mode edit/tambah/hapus hanya bisa jika login.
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

// =====================
// HANDLE ACTIONS (ADMIN)
// =====================
if (in_array($action, ['add', 'edit', 'delete'], true)) {
    require_login();

    if ($action === 'delete') {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
            if ($id > 0) {
                mysqli_query($conn, "DELETE FROM bahasa WHERE id={$id} LIMIT 1");
                header("Location: bahasa.php?msg=" . urlencode("Data skill berhasil dihapus."));
                exit;
            }
        }
        header("Location: bahasa.php?msg=" . urlencode("Permintaan hapus tidak valid."));
        exit;
    }

    // add / edit
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nama = mysqli_real_escape_string($conn, $_POST['nama_bahasa'] ?? '');
        $tingkat = mysqli_real_escape_string($conn, $_POST['tingkat'] ?? '');
        $ket = mysqli_real_escape_string($conn, $_POST['keterangan'] ?? '');

        if (trim($nama) === '' || trim($tingkat) === '') {
            $err = 'Nama skill dan tingkat kemampuan wajib diisi.';
        } else {
            if ($action === 'add') {
                $sql = "INSERT INTO bahasa (nama_bahasa, tingkat, keterangan) VALUES ('$nama', '$tingkat', '$ket')";
                mysqli_query($conn, $sql);
                header("Location: bahasa.php?msg=" . urlencode("Data skill berhasil ditambahkan."));
                exit;
            }
            if ($action === 'edit') {
                $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
                if ($id > 0) {
                    $sql = "UPDATE bahasa SET nama_bahasa='$nama', tingkat='$tingkat', keterangan='$ket' WHERE id={$id} LIMIT 1";
                    mysqli_query($conn, $sql);
                    header("Location: bahasa.php?msg=" . urlencode("Data skill berhasil diperbarui."));
                    exit;
                }
                $err = 'ID tidak valid.';
            }
        }
    }
}

// =====================
// DATA LIST
// =====================
$res = mysqli_query($conn, "SELECT * FROM bahasa ORDER BY id ASC");

// Jika sedang edit, ambil data target
$edit_row = null;
if ($action === 'edit' && is_logged_in()) {
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    if ($id > 0) {
        $q = mysqli_query($conn, "SELECT * FROM bahasa WHERE id={$id} LIMIT 1");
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
            <h1 class="page-title">Bahasa / Skill</h1>
            <p class="page-subtitle">Daftar bahasa pemrograman, teknologi, atau skill yang saya kuasai.</p>
        </div>

        <div class="page-actions">
            <?php if (is_logged_in()): ?>
                <a class="btn btn-secondary" href="bahasa.php?action=add">+ Tambah Skill</a>
            <?php else: ?>
                <a class="btn btn-secondary" href="index.php?return=<?php echo urlencode('bahasa.php?action=add'); ?>">Login untuk edit</a>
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
            $val_nama = $is_edit ? ($edit_row['nama_bahasa'] ?? '') : '';
            $val_tingkat = $is_edit ? ($edit_row['tingkat'] ?? '') : '';
            $val_ket = $is_edit ? ($edit_row['keterangan'] ?? '') : '';
        ?>

        <div class="form-card">
            <h3 class="form-title"><?php echo $is_edit ? 'Edit Skill' : 'Tambah Skill'; ?></h3>
            <form method="post" class="form-grid">
                <div class="form-field">
                    <label>Nama Bahasa / Skill <span class="req">*</span></label>
                    <input type="text" name="nama_bahasa" value="<?php echo htmlspecialchars($val_nama); ?>" required>
                </div>
                <div class="form-field">
                    <label>Tingkat Kemampuan <span class="req">*</span></label>
                    <select name="tingkat" required>
                        <?php
                            $opts = ['Dasar','Menengah','Mahir'];
                            if ($val_tingkat && !in_array($val_tingkat, $opts, true)) {
                                array_unshift($opts, $val_tingkat);
                            }
                            foreach ($opts as $o) {
                                $sel = ($o === $val_tingkat) ? 'selected' : '';
                                echo "<option value=\"" . htmlspecialchars($o) . "\" $sel>" . htmlspecialchars($o) . "</option>";
                            }
                        ?>
                    </select>
                </div>
                <div class="form-field full">
                    <label>Keterangan</label>
                    <textarea name="keterangan" rows="3" placeholder="Opsional..."><?php echo htmlspecialchars($val_ket); ?></textarea>
                </div>

                <div class="form-actions full">
                    <a class="btn btn-ghost" href="bahasa.php">Batal</a>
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
                    <th>Nama Bahasa / Skill</th>
                    <th>Tingkat Kemampuan</th>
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
                        echo "<td>" . htmlspecialchars($row['nama_bahasa']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['tingkat']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['keterangan']) . "</td>";

                        if (is_logged_in()) {
                            $id = (int)$row['id'];
                            echo "<td>";
                            echo "<a class='btn-mini' href='bahasa.php?action=edit&id={$id}'>Edit</a>";
                            echo "<form method='post' action='bahasa.php?action=delete' class='inline-form' onsubmit=\"return confirm('Hapus data ini?');\">";
                            echo "<input type='hidden' name='id' value='{$id}'>";
                            echo "<button type='submit' class='btn-mini danger'>Hapus</button>";
                            echo "</form>";
                            echo "</td>";
                        }

                        echo "</tr>";
                    }
                } else {
                    $colspan = is_logged_in() ? 5 : 4;
                    echo "<tr><td colspan='{$colspan}' class='empty-row'>Belum ada data bahasa / skill.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</section>

<?php include "footer.php"; ?>
