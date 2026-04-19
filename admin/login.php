<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = $_POST['username'] ?? '';
    $p = $_POST['password'] ?? '';
    // Demo credentials — replace with DB verification
    if ($u === 'admin' && $p === 'password') {
        $_SESSION['is_admin'] = true;
        header('Location: /restaurant-system/admin/menu.php');
        exit;
    }
    $error = 'Invalid credentials';
}
?>
<!doctype html>
<html><head><title>Admin Login</title></head><body>
<h2>Admin Login</h2>
<?php if ($error): ?><p style="color:red"><?=htmlspecialchars($error)?></p><?php endif; ?>
<form method="post">
  <label>Username <input name="username"></label><br>
  <label>Password <input type="password" name="password"></label><br>
  <button type="submit">Login</button>
</form>
</body></html>
