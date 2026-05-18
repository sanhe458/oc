<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

$pageTitle = '首页';
$currentPage = 'home';
$breadcrumb = [['label' => '首页']];

$db = getDB();
$characters = $db->query("SELECT * FROM characters WHERE is_published = 1 ORDER BY sort_order ASC, created_at DESC")->fetchAll();

ob_start();
require __DIR__ . '/includes/header.php';
?>

<section class="hero-section">
  <canvas class="tree-canvas"></canvas>
  <div class="hero-overlay">
    <h1 class="hero-title">OC 原创角色展览馆</h1>
    <p class="hero-subtitle">踏 入 幻 想 的 世 界</p>
  </div>
  <div class="hero-scroll-hint">探索角色</div>
</section>

<div id="cards-section">
  <div class="section-header">
    <h2>角色目录</h2>
    <div class="section-line"></div>
    <p>CHARACTERS</p>
  </div>

  <div class="card-grid">
    <?php foreach ($characters as $char): ?>
      <a href="<?= BASE_URL ?>/detail/character.php?id=<?= $char['id'] ?>" class="card">
        <div class="card-header">
          <div class="card-avatar">
            <?= !empty($char['avatar']) ? '<img src="' . h($char['avatar']) . '" alt="" class="card-avatar-img">' : '✨' ?>
          </div>
          <div class="card-info">
            <h3><?= h($char['name']) ?></h3>
            <?php if (!empty($char['title'])): ?>
              <span class="card-tag"><?= h($char['title']) ?></span>
            <?php endif; ?>
            <?php if (!empty($char['element'])): ?>
              <span class="card-tag"><?= h($char['element']) ?></span>
            <?php endif; ?>
          </div>
        </div>
        <p class="card-desc"><?= h($char['description']) ?></p>
        <div class="card-meta">
          <span><?= timeAgo($char['updated_at']) ?></span>
        </div>
      </a>
    <?php endforeach; ?>
  </div>

  <?php if (empty($characters)): ?>
    <div class="empty-state">
      <span class="empty-icon">🌱</span>
      <p>暂无角色数据，请前往后台添加。</p>
    </div>
  <?php endif; ?>
</div>

<div style="text-align:center;margin:60px 0 40px;">
  <a href="<?= BASE_URL ?>/pages/characters.php" class="btn btn-ghost">查看全部角色 →</a>
</div>

<?php
require __DIR__ . '/includes/footer.php';
ob_end_flush();