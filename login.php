<?php
session_start();
require_once 'config/koneksi.php';
require_once 'config/settings.php';

$error = '';
$settings = loadSettings();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $loginSuccess = false;

    $stmt = mysqli_prepare($koneksi, "SELECT password FROM users WHERE email = ? LIMIT 1");
    if ($stmt) {
        $hash = '';
        mysqli_stmt_bind_param($stmt, 's', $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $hash);
        if (mysqli_stmt_fetch($stmt)) {
            if ($hash !== null && (password_verify($password, $hash) || $password === $hash)) {
                $loginSuccess = true;
            }
        }
        mysqli_stmt_close($stmt);
    }

    if (!$loginSuccess) {
        $adminUser = $settings['admin_user'] ?? 'admin';
        $adminHash = $settings['admin_password'] ?? '';
        if ($email === $adminUser && ($adminHash === '' ? $password === 'admin' : password_verify($password, $adminHash))) {
            $loginSuccess = true;
        }
    }

    if ($loginSuccess) {
        $_SESSION['user'] = 'Admin';
        header('Location: index.php');
        exit;
    }

    $error = 'Email atau password salah. Gunakan admin/admin atau kredensial dari tabel users.';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - LONDRIYUK</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <main class="login-page">
        <section class="login-card">
            <h1>Masuk ke LONDRIYUK</h1>
            <?php if ($error): ?>
                <div class="alert"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            <form method="post" action="login.php">
                <label>
                    Username atau Email
                    <input type="text" name="email" required>
                </label>
                <label>
                    Password
                    <input type="password" name="password" required>
                </label>
                <button type="submit">Masuk</button>
            </form>
        </section>
    </main>
</body>
</html>
