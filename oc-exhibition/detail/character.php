<?php
declare(strict_types=1);
require_once __DIR__ . '/../config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) redirect(BASE_URL . '/pages/characters.php');

$db = getDB();
$stmt = $db->prepare("SELECT * FROM characters WHERE id = ? AND is_published = 1");
$stmt->execute([$id]);
$item = $stmt->fetch();

if (!$item) {
    http_response_code(404);
    die('未找到该角色');
}

function parseMarkdown(string $text): string
{
    $text = htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
    $text = preg_replace('/^### (.+)$/m', '<h3>$1</h3>', $text);
    $text = preg_replace('/^## (.+)$/m', '<h2>$1</h2>', $text);
    $text = preg_replace('/^# (.+)$/m', '<h1>$1</h1>', $text);
    $text = preg_replace('/\*\*(.+?)\*\*/', '<strong>$1</strong>', $text);
    $text = preg_replace('/\*(.+?)\*/', '<em>$1</em>', $text);
    $text = preg_replace('/^- (.+)$/m', '<li>$1</li>', $text);
    $text = preg_replace('/(<li>.*<\/li>)/s', '<ul>$1</ul>', $text);
    $text = preg_replace('/<\/ul>\s*<ul>/', '', $text);
    $text = preg_replace('/^(\d+)\. (.+)$/m', '<li>$2</li>', $text);
    $text = preg_replace('/^> (.+)$/m', '<blockquote>$1</blockquote>', $text);
    $text = preg_replace('/^---$/m', '<hr>', $text);
    $text = nl2br($text);
    $text = preg_replace('/<\/p><br \/>/', '</p>', $text);
    $text = preg_replace('/<br \/>\s*<br \/>/', '</p><p>', $text);
    $text = '<p>' . $text . '</p>';
    $text = preg_replace('/<p><h([1-3])>/', '<h$1>', $text);
    $text = preg_replace('/<\/h([1-3])><\/p>/', '</h$1>', $text);
    $text = preg_replace('/<p><ul>/', '<ul>', $text);
    $text = preg_replace('/<\/ul><\/p>/', '</ul>', $text);
    $text = preg_replace('/<p><blockquote>/', '<blockquote>', $text);
    $text = preg_replace('/<\/blockquote><\/p>/', '</blockquote>', $text);
    $text = preg_replace('/<p><hr><\/p>/', '<hr>', $text);
    return $text;
}

$pageTitle = h($item['name']);
$currentPage = 'characters';
$breadcrumb = [
    ['label' => '首页', 'url' => BASE_URL . '/'],
    ['label' => '角色目录', 'url' => BASE_URL . '/pages/characters.php'],
    ['label' => h($item['name'])],
];

ob_start();
require __DIR__ . '/../includes/header.php';
?>

<div class="detail-page">
  <div class="detail-hero">
    <h1><?= h($item['name']) ?></h1>
    <?php if (!empty($item['title'])): ?>
      <div class="detail-subtitle"><?= h($item['title']) ?></div>
    <?php endif; ?>
    <div class="detail-tags">
      <?php if (!empty($item['element'])): ?>
        <span class="detail-tag">元素：<?= h($item['element']) ?></span>
      <?php endif; ?>
      <span class="detail-tag">更新于 <?= date('Y-m-d', strtotime($item['updated_at'])) ?></span>
    </div>
  </div>

  <div class="detail-content">
    <?php if (!empty($item['content'])): ?>
      <?= parseMarkdown($item['content']) ?>
    <?php else: ?>
      <p><?= h($item['description']) ?></p>
    <?php endif; ?>
  </div>

  <a href="<?= BASE_URL ?>/pages/characters.php" class="detail-back">← 返回角色目录</a>
</div>

<?php
require __DIR__ . '/../includes/footer.php';
ob_end_flush();