<?php
declare(strict_types=1);
require_once __DIR__ . '/../config.php';

$pageTitle = '角色目录';
$currentPage = 'characters';
$breadcrumb = [['label' => '首页', 'url' => BASE_URL . '/'], ['label' => '角色目录']];

$db = getDB();
$characters = $db->query("SELECT * FROM characters WHERE is_published = 1 ORDER BY sort_order ASC, created_at DESC")->fetchAll();

ob_start();
require __DIR__ . '/../includes/header.php';
?>

<div class="section-header">
  <h2>角色目录</h2>
  <div class="section-line"></div>
  <p>探索所有原创角色的故事与设定</p>
</div>

<div class="card-grid">
  <?php foreach ($characters as $char): ?>
    <a href="<?= BASE_URL ?>/detail/character.php?id=<?= $char['id'] ?>" class="card">
      <div class="card-header">
        <div class="card-avatar">✨</div>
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
    <p>暂无角色数据</p>
  </div>
<?php endif; ?>

<?php
require __DIR__ . '/../includes/footer.php';
ob_end_flush();