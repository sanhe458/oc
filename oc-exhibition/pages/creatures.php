<?php
declare(strict_types=1);
require_once __DIR__ . '/../config.php';

$pageTitle = '生物设定';
$currentPage = 'creatures';
$breadcrumb = [['label' => '首页', 'url' => BASE_URL . '/'], ['label' => '生物设定']];

$db = getDB();
$creatures = $db->query("SELECT * FROM creatures WHERE is_published = 1 ORDER BY sort_order ASC, created_at DESC")->fetchAll();

ob_start();
require __DIR__ . '/../includes/header.php';
?>

<div class="section-header">
  <h2>生物设定</h2>
  <div class="section-line"></div>
  <p>奇幻世界中的神秘生物图鉴</p>
</div>

<div class="card-grid">
  <?php foreach ($creatures as $creature): ?>
    <a href="<?= BASE_URL ?>/detail/creature.php?id=<?= $creature['id'] ?>" class="card">
      <div class="card-header">
        <div class="card-avatar">🦊</div>
        <div class="card-info">
          <h3><?= h($creature['name']) ?></h3>
          <?php if (!empty($creature['species'])): ?>
            <span class="card-tag"><?= h($creature['species']) ?></span>
          <?php endif; ?>
          <?php if (!empty($creature['habitat'])): ?>
            <span class="card-tag"><?= h($creature['habitat']) ?></span>
          <?php endif; ?>
        </div>
      </div>
      <p class="card-desc"><?= h($creature['description']) ?></p>
      <div class="card-meta">
        <span><?= timeAgo($creature['updated_at']) ?></span>
      </div>
    </a>
  <?php endforeach; ?>
</div>

<?php if (empty($creatures)): ?>
  <div class="empty-state">
    <span class="empty-icon">🦋</span>
    <p>暂无生物数据</p>
  </div>
<?php endif; ?>

<?php
require __DIR__ . '/../includes/footer.php';
ob_end_flush();