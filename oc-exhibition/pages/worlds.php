<?php
declare(strict_types=1);
require_once __DIR__ . '/../config.php';

$pageTitle = '世界观设定';
$currentPage = 'worlds';
$breadcrumb = [['label' => '首页', 'url' => BASE_URL . '/'], ['label' => '世界观设定']];

$db = getDB();
$worlds = $db->query("SELECT * FROM worlds WHERE is_published = 1 ORDER BY sort_order ASC, created_at DESC")->fetchAll();

ob_start();
require __DIR__ . '/../includes/header.php';
?>

<div class="section-header">
  <h2>世界观设定</h2>
  <div class="section-line"></div>
  <p>构筑幻想世界的基石</p>
</div>

<div class="card-grid">
  <?php foreach ($worlds as $world): ?>
    <a href="<?= BASE_URL ?>/detail/world.php?id=<?= $world['id'] ?>" class="card">
      <div class="card-header">
        <div class="card-avatar">🌍</div>
        <div class="card-info">
          <h3><?= h($world['title']) ?></h3>
          <?php if (!empty($world['subtitle'])): ?>
            <span class="card-tag"><?= h($world['subtitle']) ?></span>
          <?php endif; ?>
        </div>
      </div>
      <p class="card-desc"><?= h($world['description']) ?></p>
      <div class="card-meta">
        <span><?= timeAgo($world['updated_at']) ?></span>
      </div>
    </a>
  <?php endforeach; ?>
</div>

<?php if (empty($worlds)): ?>
  <div class="empty-state">
    <span class="empty-icon">🌍</span>
    <p>暂无世界观数据</p>
  </div>
<?php endif; ?>

<?php
require __DIR__ . '/../includes/footer.php';
ob_end_flush();