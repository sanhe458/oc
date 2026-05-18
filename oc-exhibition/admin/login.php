<?php
declare(strict_types=1);
require_once __DIR__ . '/../config.php';

if (isAdmin()) redirect(BASE_URL . '/admin/');

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($username === ADMIN_USER && password_verify($password, ADMIN_PASS_HASH)) {
        $_SESSION['admin_logged_in'] = true;
        redirect(BASE_URL . '/admin/');
    } else {
        $error = '用户名或密码错误';
    }
}

?><!DOCTYPE html>
<html lang="zh-CN">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>管理员登录 - <?= SITE_NAME ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Noto+Sans+SC:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<div class="admin-login">
  <div class="admin-login-card">
    <h1>🔐 管理员登录</h1>

    <?php if ($error): ?>
      <div class="toast error" style="position:static;margin-bottom:16px;"><?= h($error) ?></div>
    <?php endif; ?>

    <form method="post">
      <input type="text" name="username" placeholder="用户名" required autocomplete="username">
      <input type="password" name="password" placeholder="密码" required autocomplete="current-password">
      <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;">登 录</button>
    </form>

    <p style="margin-top:20px;font-size:12px;color:var(--text-muted);">
      默认账号: admin / admin123
    </p>

    <a href="<?= BASE_URL ?>/" style="display:inline-block;margin-top:16px;font-size:13px;color:var(--accent-purple);text-decoration:none;">← 返回首页</a>
  </div>
</div>
</body>
</html>