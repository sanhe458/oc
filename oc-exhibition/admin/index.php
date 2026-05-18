<?php
declare(strict_types=1);
require_once __DIR__ . '/../config.php';
requireAdmin();

$db = getDB();

$type = $_GET['type'] ?? 'characters';
$allowed = ['characters', 'worlds', 'plants', 'creatures'];
if (!in_array($type, $allowed)) $type = 'characters';

$items = $db->query("SELECT * FROM `{$type}` ORDER BY sort_order ASC, created_at DESC")->fetchAll();

$labels = [
    'characters' => ['name' => '角色', 'fields' => ['name' => '名称', 'title' => '称号', 'element' => '元素']],
    'worlds' => ['name' => '世界观', 'fields' => ['title' => '标题', 'subtitle' => '副标题']],
    'plants' => ['name' => '植物', 'fields' => ['name' => '名称', 'scientific_name' => '学名', 'habitat' => '栖息地']],
    'creatures' => ['name' => '生物', 'fields' => ['name' => '名称', 'species' => '物种', 'habitat' => '栖息地']],
];

$label = $labels[$type];

$pageTitle = '管理后台';
$currentPage = '';
$breadcrumb = [['label' => '管理后台']];

ob_start();
require __DIR__ . '/../includes/header.php';
?>

<div class="section-header">
  <h2>管理后台</h2>
  <div class="section-line"></div>
  <p>管理所有展览馆内容</p>
</div>

<div style="display:flex;gap:12px;margin-bottom:32px;flex-wrap:wrap;">
  <?php foreach ($allowed as $t): ?>
    <a href="?type=<?= $t ?>" class="btn <?= $type === $t ? 'btn-primary' : 'btn-ghost' ?>">
      <?= $labels[$t]['name'] ?>
    </a>
  <?php endforeach; ?>
  <a href="<?= BASE_URL ?>/admin/logout.php" class="btn btn-ghost" style="margin-left:auto;">退出登录</a>
</div>

<div class="admin-toolbar">
  <h3 style="font-weight:400;letter-spacing:1px;"><?= $label['name'] ?>列表</h3>
  <a href="edit.php?type=<?= $type ?>" class="btn btn-primary">+ 新增<?= $label['name'] ?></a>
</div>

<div class="admin-table-wrap">
  <table class="admin-table">
    <thead>
      <tr>
        <th>ID</th>
        <?php foreach ($label['fields'] as $key => $fieldName): ?>
          <th><?= $fieldName ?></th>
        <?php endforeach; ?>
        <th>状态</th>
        <th>更新</th>
        <th>操作</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($items as $item): ?>
        <tr>
          <td><?= $item['id'] ?></td>
          <?php foreach ($label['fields'] as $key => $fieldName): ?>
            <td><?= h($item[$key] ?? '') ?></td>
          <?php endforeach; ?>
          <td><?= $item['is_published'] ? '✅ 已发布' : '⏸ 草稿' ?></td>
          <td style="font-size:12px;"><?= timeAgo($item['updated_at']) ?></td>
          <td>
            <div class="admin-actions">
              <a href="edit.php?type=<?= $type ?>&id=<?= $item['id'] ?>" class="edit-btn">编辑</a>
              <button class="del-btn" onclick="confirmDelete('delete.php?type=<?= $type ?>&id=<?= $item['id'] ?>')">删除</button>
            </div>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (empty($items)): ?>
        <tr><td colspan="<?= 5 + count($label['fields']) ?>" style="text-align:center;padding:32px;color:var(--text-muted);">暂无数据</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?php
require __DIR__ . '/../includes/footer.php';
ob_end_flush();