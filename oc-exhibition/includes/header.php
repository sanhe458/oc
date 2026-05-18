<?php
declare(strict_types=1);
require_once __DIR__ . '/../config.php';
?><!DOCTYPE html>
<html lang="zh-CN">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= isset($pageTitle) ? h($pageTitle) . ' - ' : '' ?><?= SITE_NAME ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Noto+Sans+SC:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<div class="particles-container"></div>

<button class="hamburger" aria-label="菜单">
  <span></span><span></span><span></span>
</button>

<div class="sidebar-overlay"></div>

<aside class="sidebar">
  <div class="sidebar-logo">
    <span class="logo-icon">🌳</span>
    <span class="logo-text">OC 展览馆</span>
  </div>
  <nav class="sidebar-nav">
    <a href="<?= BASE_URL ?>/" class="<?= ($currentPage ?? '') === 'home' ? 'active' : '' ?>">
      <span class="nav-icon">🏠</span> 首页
    </a>
    <a href="<?= BASE_URL ?>/pages/characters.php" class="<?= ($currentPage ?? '') === 'characters' ? 'active' : '' ?>">
      <span class="nav-icon">✨</span> 角色目录
    </a>
    <a href="<?= BASE_URL ?>/pages/worlds.php" class="<?= ($currentPage ?? '') === 'worlds' ? 'active' : '' ?>">
      <span class="nav-icon">🌍</span> 世界观设定
    </a>
    <a href="<?= BASE_URL ?>/pages/plants.php" class="<?= ($currentPage ?? '') === 'plants' ? 'active' : '' ?>">
      <span class="nav-icon">🌿</span> 植物设定
    </a>
    <a href="<?= BASE_URL ?>/pages/creatures.php" class="<?= ($currentPage ?? '') === 'creatures' ? 'active' : '' ?>">
      <span class="nav-icon">🦊</span> 生物设定
    </a>
  </nav>
  <div class="sidebar-footer">
    <?php if (isAdmin()): ?>
      <a href="<?= BASE_URL ?>/admin/">⚙️ 管理后台</a> &nbsp;
      <a href="<?= BASE_URL ?>/admin/logout.php">退出</a>
    <?php else: ?>
      <a href="<?= BASE_URL ?>/admin/login.php">🔐 管理员登录</a>
    <?php endif; ?>
  </div>
</aside>

<main class="main-content">
  <div class="topbar">
    <div class="breadcrumb">
      <?php if (isset($breadcrumb)): ?>
        <?php foreach ($breadcrumb as $i => $crumb): ?>
          <?php if ($i > 0): ?><span>/</span><?php endif; ?>
          <?php if (!empty($crumb['url'])): ?>
            <a href="<?= h($crumb['url']) ?>"><?= h($crumb['label']) ?></a>
          <?php else: ?>
            <?= h($crumb['label']) ?>
          <?php endif; ?>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
  <div class="content-area page-transition">