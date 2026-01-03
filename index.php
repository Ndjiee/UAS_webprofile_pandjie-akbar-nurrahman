<?php
session_start();
require_once "config/koneksi.php";

if (isset($_SESSION['login']) && $_SESSION['login'] === true) {
    header("Location: dashboard.php");
    exit;
}

$return_to = '';
if (isset($_GET['return'])) {
    $return_to = $_GET['return'];
} elseif (isset($_SESSION['return_to'])) {
    $return_to = $_SESSION['return_to'];
}

$_SESSION['return_to'] = $return_to;

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST['return'])) {
        $_SESSION['return_to'] = $_POST['return'];
    }
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $sql = "SELECT * FROM users WHERE username = '$username' AND password = '$password' LIMIT 1";
    $res = mysqli_query($conn, $sql);

    if ($res && mysqli_num_rows($res) === 1) {
        $row = mysqli_fetch_assoc($res);

        $_SESSION['login'] = true;
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['username'] = $row['username'];
        $_SESSION['nama_lengkap'] = $row['nama_lengkap'];

        $dest = 'dashboard.php';
        if (!empty($_SESSION['return_to'])) {
            $candidate = $_SESSION['return_to'];
            if (strpos($candidate, '://') === false && strpos($candidate, '\\') === false) {
                $dest = $candidate;
            }
        }
        unset($_SESSION['return_to']);
        header("Location: " . $dest);
        exit;
    } else {
        $error = "Username atau password salah.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - MyProfile</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="login-body">
    <div class="login-card">
        <div class="login-header">
            <h1>MyProfile</h1>
            <p>Login khusus admin (untuk menambah/mengubah data Skill & Piagam)</p>
        </div>
        <?php if ($error !== ""): ?>
            <div class="alert"><?php echo $error; ?></div>
        <?php endif; ?>
        <form method="post" class="form-login">
            <?php if (!empty($return_to)): ?>
                <input type="hidden" name="return" value="<?php echo htmlspecialchars($return_to); ?>">
            <?php endif; ?>
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" required autocomplete="off" placeholder="Masukkan username">
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required placeholder="Masukkan password">
            </div>
            <button type="submit" class="btn btn-primary">Masuk</button>
            <p class="login-demo">Demo akun: <b>pandjie</b> | <b>12345</b></p>
        </form>
    </div>
</body>
</html>
