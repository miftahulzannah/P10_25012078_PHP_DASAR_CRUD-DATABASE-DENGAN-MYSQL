<?php
session_start();

if (isset($_SESSION['id_login'], $_SESSION['username'])) {
    header('Location: index.php');
    exit;
}

require 'koneksi.php';

$error = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Username dan password wajib diisi.';
    } else {
        $stmt = mysqli_prepare(
            $koneksi,
            'SELECT id_login, username, password_hash
             FROM login
             WHERE username = ?
             LIMIT 1'
        );
        mysqli_stmt_bind_param($stmt, 's', $username);
        mysqli_stmt_execute($stmt);
        $hasil = mysqli_stmt_get_result($stmt);
        $akun = mysqli_fetch_assoc($hasil);
        mysqli_stmt_close($stmt);

        if ($akun && password_verify($password, $akun['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['id_login'] = (int) $akun['id_login'];
            $_SESSION['username'] = $akun['username'];
            $_SESSION['login_time'] = time();
            header('Location: index.php');
            exit;
        }

        $error = 'Username atau password salah.';
    }
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>
    <link rel="stylesheet" href="login.css">
</head>
<body class="login-page">
    <main class="login-shell">
        <section class="login-card" aria-labelledby="login-title">
            <div class="login-heading">
                <span class="login-badge" aria-hidden="true">A</span>
                <div>
                    <p class="login-kicker">Selamat datang</p>
                    <h1 id="login-title">Masuk ke akun</h1>
                </div>
            </div>

            <?php if ($error !== ''): ?>
                <p class="error" role="alert"><?= e($error) ?></p>
            <?php endif; ?>

            <form method="post" class="login-form" novalidate>
                <div class="form-group">
                    <label for="username">Username</label>
                    <input
                        id="username"
                        name="username"
                        type="text"
                        maxlength="50"
                        autocomplete="username"
                        value="<?= e($username) ?>"
                        placeholder="Masukkan username"
                        required
                        autofocus
                    >
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        autocomplete="current-password"
                        placeholder="Masukkan password"
                        required
                    >
                </div>

                <button class="button" type="submit">Masuk</button>
            </form>
        </section>
    </main>
</body>
</html>