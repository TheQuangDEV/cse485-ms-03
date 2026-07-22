<?php

declare(strict_types=1);

session_start();

// Da login roi thi khoi hien form
if (!empty($_SESSION['auth'])) {
    header('Location: dashboard.php');
    exit;
}

function h(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === 'admin' && $password === 'MiniShop@03') {
        // Chong session fixation: cap lai session id sau khi login thanh cong
        session_regenerate_id(true);

        $_SESSION['auth'] = true;
        $_SESSION['username'] = $username;

        header('Location: dashboard.php');
        exit;
    }

    $error = 'Sai thong tin dang nhap';
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>MiniShop Login</title>
<style>
  body { font-family: system-ui, Arial, sans-serif; max-width: 420px; margin: 60px auto; padding: 0 16px; color: #222; }
  .box { background: #f9f9f9; border: 1px solid #ddd; padding: 20px; border-radius: 6px; }
  .box label { display: block; margin: 10px 0 4px; font-weight: 600; }
  .box input { width: 100%; padding: 8px 10px; box-sizing: border-box; }
  .box button { margin-top: 16px; padding: 8px 16px; background: #2563eb; color: #fff; border: none; border-radius: 4px; cursor: pointer; }
  .box button:hover { background: #1d4ed8; }
  .error { background: #fdecea; color: #a11; border: 1px solid #f5c2c0; padding: 10px 14px; border-radius: 4px; margin-top: 16px; }
</style>
</head>
<body>

<h1>Dang nhap MiniShop</h1>

<?php if ($error !== ''): ?>
  <div class="error"><?= h($error) ?></div>
<?php endif; ?>

<div class="box">
  <form method="post" action="login.php">
    <label for="username">Username</label>
    <input type="text" id="username" name="username" required autocomplete="username">

    <label for="password">Password</label>
    <input type="password" id="password" name="password" required autocomplete="current-password">

    <button type="submit">Dang nhap</button>
  </form>
</div>

</body>
</html>
