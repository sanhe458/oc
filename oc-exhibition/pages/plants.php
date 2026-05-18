<?php
declare(strict_types=1);
require_once __DIR__ . '/../config.php';

$pageTitle = '植物设定';
$currentPage = 'plants';
$breadcrumb = [['label' => '首页', 'url' => BASE_URL . '/'], ['label' => '植物设定']];

$db = getDB();
$plants = $db->query("SELECT * FROM plants WHERE is_published = 1 ORDER BY sort_order ASC, created_at DESC")->fetchAll();

ob_start();
require __DIR__ . '/../includes/header.php';
?>

<div class="section-header">
  <h2>植物设定</h2>
  <div class="section-line"></div>
  <p>奇幻世界中的珍稀植物图鉴</p>
</div>

<div class="card-grid">
  <?php foreach ($plants as $plant): ?>
    <a href="<?= BASE_URL ?>/detail/plant.php?id=<?= $plant['id'] ?>" class="card">
      <div class="card-header">
        <div class="card-avatar">🌿</div>
        <div class="card-info">
          <h3><?= h($plant['name']) ?></h3>
          <?php if (!empty($plant['scientific_name'])): ?>
            <span class="card-tag"><?= h($plant['scientific_name']) ?></span>
          <?php endif; ?>
          <?php if (!empty($plant['habitat'])): ?>
            <span class="card-tag"><?= h($plant['habitat']) ?></span>
          <?php endif; ?>
        </div>
      </div>
      <p class="card-desc"><?= h($plant['description']) ?></p>
      <div class="card-meta">
        <span><?= timeAgo($plant['updated_at']) ?></span>
      </div>
    </a>
  <?php endforeach; ?>
</div>

<?php if (empty($plants)): ?>
  <div class="empty-state">
    <span class="empty-icon">🌱</span>
    <p>暂无植物数据</p>
  </div>
<?php endif; ?>

<?php
require __DIR__ . '/../includes/footer.php';
ob_end_flush();