<?php
declare(strict_types=1);
require_once __DIR__ . '/../config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) redirect(BASE_URL . '/pages/plants.php');

$db = getDB();
$stmt = $db->prepare("SELECT * FROM plants WHERE id = ? AND is_published = 1");
$stmt->execute([$id]);
$item = $stmt->fetch();

if (!$item) { http_response_code(404); die('未找到该植物设定'); }

function md2html(string $t): string {
    $t = htmlspecialchars($t, ENT_QUOTES, 'UTF-8');
    $t = preg_replace('/^### (.+)$/m', '<h3>$1</h3>', $t);
    $t = preg_replace('/^## (.+)$/m', '<h2>$1</h2>', $t);
    $t = preg_replace('/^# (.+)$/m', '<h1>$1</h1>', $t);
    $t = preg_replace('/\*\*(.+?)\*\*/', '<strong>$1</strong>', $t);
    $t = preg_replace('/\*(.+?)\*/', '<em>$1</em>', $t);
    $t = preg_replace('/^- (.+)$/m', '<li>$1</li>', $t);
    $t = preg_replace('/(<li>.*<\/li>)/s', '<ul>$1</ul>', $t);
    $t = preg_replace('/<\/ul>\s*<ul>/', '', $t);
    $t = preg_replace('/^(\d+)\. (.+)$/m', '<li>$2</li>', $t);
    $t = preg_replace('/^> (.+)$/m', '<blockquote>$1</blockquote>', $t);
    $t = preg_replace('/^---$/m', '<hr>', $t);
    $t = nl2br($t);
    $t = '<p>' . $t . '</p>';
    $t = preg_replace('/<p><h([1-3])>/', '<h$1>', $t);
    $t = preg_replace('/<\/h([1-3])><\/p>/', '</h$1>', $t);
    $t = preg_replace('/<p><ul>/', '<ul>', $t);
    $t = preg_replace('/<\/ul><\/p>/', '</ul>', $t);
    $t = preg_replace('/<p><blockquote>/', '<blockquote>', $t);
    $t = preg_replace('/<\/blockquote><\/p>/', '</blockquote>', $t);
    $t = preg_replace('/<p><hr><\/p>/', '<hr>', $t);
    return $t;
}

$pageTitle = h($item['name']);
$currentPage = 'plants';
$breadcrumb = [['label' => '首页', 'url' => BASE_URL . '/'], ['label' => '植物设定', 'url' => BASE_URL . '/pages/plants.php'], ['label' => h($item['name'])]];

ob_start();
require __DIR__ . '/../includes/header.php';
?>

<div class="detail-page">
  <div class="detail-hero">
    <h1><?= h($item['name']) ?></h1>
    <?php if (!empty($item['scientific_name'])): ?><div class="detail-subtitle" style="font-style:italic;"><?= h($item['scientific_name']) ?></div><?php endif; ?>
    <div class="detail-tags">
      <?php if (!empty($item['habitat'])): ?><span class="detail-tag">栖息地：<?= h($item['habitat']) ?></span><?php endif; ?>
      <span class="detail-tag">更新于 <?= date('Y-m-d', strtotime($item['updated_at'])) ?></span>
    </div>
  </div>
  <div class="detail-content"><?= !empty($item['content']) ? md2html($item['content']) : '<p>' . h($item['description']) . '</p>' ?></div>
  <a href="<?= BASE_URL ?>/pages/plants.php" class="detail-back">← 返回植物设定</a>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ob_end_flush();