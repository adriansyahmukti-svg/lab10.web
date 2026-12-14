<?php
if (Auth::check()) {
    header('Location: ' . BASE_URL . '/dashboard/index');
    exit;
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $db = new Database();
    $user = $db->getUserByUsername($username);
    if ($user && password_verify($password, $user['password'])) {
        Auth::login($user);
        header('Location: ' . BASE_URL . '/artikel/api-demo');
        exit;
    } else {
        $error = 'Username atau password salah.';
    }
}
?>
<h2>Login Pengguna</h2>
<?php if ($error): ?>
    <p style="color:#dc2626;"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>
<form method="POST" action="">
    <label for="username">Username</label>
    <input type="text" id="username" name="username" required placeholder="admin">
    <label for="password">Password</label>
    <input type="password" id="password" name="password" required placeholder="admin123">
    <button type="submit">Login</button>
</form>
