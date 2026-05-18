<?php
declare(strict_types=1);
require_once __DIR__ . '/../config.php';
requireAdmin();

$db = getDB();
$type = $_GET['type'] ?? 'characters';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$allowed = ['characters', 'worlds', 'plants', 'creatures'];
if (!in_array($type, $allowed)) redirect(BASE_URL . '/admin/');

$configs = [
    'characters' => [
        'name' => '角色',
        'fields' => [
            'name' => ['label' => '名称', 'type' => 'text'],
            'title' => ['label' => '称号', 'type' => 'text'],
            'avatar' => ['label' => '头像 URL', 'type' => 'text'],
            'element' => ['label' => '元素', 'type' => 'text'],
            'description' => ['label' => '简介描述', 'type' => 'textarea'],
        ],
    ],
    'worlds' => [
        'name' => '世界观',
        'fields' => [
            'title' => ['label' => '标题', 'type' => 'text'],
            'subtitle' => ['label' => '副标题', 'type' => 'text'],
            'cover' => ['label' => '封面 URL', 'type' => 'text'],
            'description' => ['label' => '简介描述', 'type' => 'textarea'],
        ],
    ],
    'plants' => [
        'name' => '植物',
        'fields' => [
            'name' => ['label' => '名称', 'type' => 'text'],
            'scientific_name' => ['label' => '学名', 'type' => 'text'],
            'image' => ['label' => '图片 URL', 'type' => 'text'],
            'habitat' => ['label' => '栖息地', 'type' => 'text'],
            'description' => ['label' => '简介描述', 'type' => 'textarea'],
        ],
    ],
    'creatures' => [
        'name' => '生物',
        'fields' => [
            'name' => ['label' => '名称', 'type' => 'text'],
            'species' => ['label' => '物种分类', 'type' => 'text'],
            'image' => ['label' => '图片 URL', 'type' => 'text'],
            'habitat' => ['label' => '栖息地', 'type' => 'text'],
            'description' => ['label' => '简介描述', 'type' => 'textarea'],
        ],
    ],
];

$config = $configs[$type];
$isEdit = $id > 0;
$item = [];

if ($isEdit) {
    $stmt = $db->prepare("SELECT * FROM `{$type}` WHERE id = ?");
    $stmt->execute([$id]);
    $item = $stmt->fetch();
    if (!$item) redirect(BASE_URL . '/admin/?type=' . $type);
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [];
    foreach ($config['fields'] as $key => $field) {
        $data[$key] = $_POST[$key] ?? '';
    }
    $data['content'] = $_POST['content'] ?? '';
    $data['sort_order'] = (int)($_POST['sort_order'] ?? 0);
    $data['is_published'] = isset($_POST['is_published']) ? 1 : 0;

    try {
        if ($isEdit) {
            $sets = [];
            $vals = [];
            foreach (array_keys($config['fields']) as $k) {
                $sets[] = "`{$k}` = ?";
                $vals[] = $data[$k];
            }
            $sets[] = "`content` = ?";
            $vals[] = $data['content'];
            $sets[] = "`sort_order` = ?";
            $vals[] = $data['sort_order'];
            $sets[] = "`is_published` = ?";
            $vals[] = $data['is_published'];

            $vals[] = $id;
            $stmt = $db->prepare("UPDATE `{$type}` SET " . implode(', ', $sets) . " WHERE id = ?");
            $stmt->execute($vals);
            $message = '更新成功！';
        } else {
            $cols = array_keys($config['fields']);
            $cols[] = 'content';
            $cols[] = 'sort_order';
            $cols[] = 'is_published';

            $placeholders = implode(', ', array_fill(0, count($cols), '?'));
            $vals = [];
            foreach (array_keys($config['fields']) as $k) $vals[] = $data[$k];
            $vals[] = $data['content'];
            $vals[] = $data['sort_order'];
            $vals[] = $data['is_published'];

            $stmt = $db->prepare("INSERT INTO `{$type}` (`" . implode('`, `', $cols) . "`) VALUES ({$placeholders})");
            $stmt->execute($vals);
            $newId = $db->lastInsertId();
            $message = '创建成功！';

            if (!$isEdit) {
                redirect(BASE_URL . '/admin/edit.php?type=' . $type . '&id=' . $newId . '&saved=1');
            }
        }
    } catch (PDOException $e) {
        $message = '保存失败: ' . $e->getMessage();
    }
}

$pageTitle = ($isEdit ? '编辑' : '新增') . $config['name'];
$currentPage = '';
$breadcrumb = [
    ['label' => '管理后台', 'url' => BASE_URL . '/admin/?type=' . $type],
    ['label' => $pageTitle],
];

ob_start();
require __DIR__ . '/../includes/header.php';
?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/easymde@2.18.0/dist/easymde.min.css">

<div class="section-header">
  <h2><?= $pageTitle ?></h2>
  <div class="section-line"></div>
</div>

<?php if ($message): ?>
  <div class="toast <?= strpos($message, '成功') !== false ? 'success' : 'error' ?>" style="position:static;margin-bottom:20px;"><?= h($message) ?></div>
<?php endif; ?>

<div style="max-width:900px;margin:0 auto;">
  <form method="post" id="edit-form">
    <?php foreach ($config['fields'] as $key => $field): ?>
      <div class="form-group">
        <label for="f_<?= $key ?>"><?= $field['label'] ?></label>
        <?php if ($field['type'] === 'textarea'): ?>
          <textarea name="<?= $key ?>" id="f_<?= $key ?>" rows="3" style="resize:vertical;"><?= h($isEdit ? ($item[$key] ?? '') : '') ?></textarea>
        <?php else: ?>
          <input type="text" name="<?= $key ?>" id="f_<?= $key ?>" value="<?= h($isEdit ? ($item[$key] ?? '') : '') ?>">
        <?php endif; ?>
      </div>
    <?php endforeach; ?>

    <div class="form-group">
      <label>正文内容（支持 Markdown 和可视化编辑）</label>

      <div class="editor-tabs">
        <button type="button" class="editor-tab active" data-mode="markdown" onclick="switchEditor('markdown')">📝 Markdown 编辑</button>
        <button type="button" class="editor-tab" data-mode="visual" onclick="switchEditor('visual')">🎨 可视化编辑</button>
        <button type="button" class="editor-tab" data-mode="preview" onclick="switchEditor('preview')">👁 预览</button>
      </div>

      <div id="markdown-editor-wrap">
        <textarea name="content" id="content-editor"><?= h($isEdit ? ($item['content'] ?? '') : '') ?></textarea>
      </div>

      <div id="visual-editor-wrap" style="display:none;">
        <div id="visual-toolbar" style="display:flex;gap:4px;padding:8px;background:rgba(255,255,255,0.4);border:1px solid rgba(139,125,170,0.2);border-bottom:none;border-radius:var(--radius-sm) var(--radius-sm) 0 0;flex-wrap:wrap;">
          <button type="button" onclick="visualCmd('bold')" title="加粗" style="padding:6px 10px;border:1px solid rgba(139,125,170,0.2);background:rgba(255,255,255,0.5);border-radius:4px;cursor:pointer;font-weight:bold;">B</button>
          <button type="button" onclick="visualCmd('italic')" title="斜体" style="padding:6px 10px;border:1px solid rgba(139,125,170,0.2);background:rgba(255,255,255,0.5);border-radius:4px;cursor:pointer;font-style:italic;">I</button>
          <button type="button" onclick="visualHeading(1)" title="一级标题" style="padding:6px 10px;border:1px solid rgba(139,125,170,0.2);background:rgba(255,255,255,0.5);border-radius:4px;cursor:pointer;">H1</button>
          <button type="button" onclick="visualHeading(2)" title="二级标题" style="padding:6px 10px;border:1px solid rgba(139,125,170,0.2);background:rgba(255,255,255,0.5);border-radius:4px;cursor:pointer;">H2</button>
          <button type="button" onclick="visualHeading(3)" title="三级标题" style="padding:6px 10px;border:1px solid rgba(139,125,170,0.2);background:rgba(255,255,255,0.5);border-radius:4px;cursor:pointer;">H3</button>
          <button type="button" onclick="visualList('ul')" title="无序列表" style="padding:6px 10px;border:1px solid rgba(139,125,170,0.2);background:rgba(255,255,255,0.5);border-radius:4px;cursor:pointer;">• 列表</button>
          <button type="button" onclick="visualList('ol')" title="有序列表" style="padding:6px 10px;border:1px solid rgba(139,125,170,0.2);background:rgba(255,255,255,0.5);border-radius:4px;cursor:pointer;">1. 列表</button>
          <button type="button" onclick="visualQuote()" title="引用" style="padding:6px 10px;border:1px solid rgba(139,125,170,0.2);background:rgba(255,255,255,0.5);border-radius:4px;cursor:pointer;">❝</button>
          <button type="button" onclick="visualHR()" title="分割线" style="padding:6px 10px;border:1px solid rgba(139,125,170,0.2);background:rgba(255,255,255,0.5);border-radius:4px;cursor:pointer;">—</button>
        </div>
        <div id="visual-editor" contenteditable="true" style="min-height:400px;padding:16px;border:1px solid rgba(139,125,170,0.2);border-top:none;border-radius:0 0 var(--radius-sm) var(--radius-sm);background:rgba(255,255,255,0.5);outline:none;font-size:14px;line-height:1.8;color:var(--text-primary);overflow-y:auto;"></div>
      </div>

      <div id="preview-wrap" style="display:none;">
        <div id="preview-content" class="detail-content" style="min-height:400px;padding:24px;"></div>
      </div>
    </div>

    <div style="display:flex;gap:16px;align-items:center;flex-wrap:wrap;">
      <div class="form-group" style="flex:1;min-width:120px;">
        <label for="f_sort">排序</label>
        <input type="number" name="sort_order" id="f_sort" value="<?= h($isEdit ? ($item['sort_order'] ?? 0) : 0) ?>" style="width:100px;">
      </div>
      <div class="form-group" style="display:flex;align-items:center;gap:8px;margin-top:24px;">
        <input type="checkbox" name="is_published" id="f_pub" value="1" <?= (!$isEdit || ($item['is_published'] ?? 1)) ? 'checked' : '' ?> style="width:18px;height:18px;">
        <label for="f_pub" style="margin:0;">已发布</label>
      </div>
    </div>

    <div style="display:flex;gap:12px;margin-top:24px;">
      <button type="submit" class="btn btn-primary">💾 保存</button>
      <a href="<?= BASE_URL ?>/admin/?type=<?= $type ?>" class="btn btn-ghost">取消</a>
    </div>
  </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/easymde@2.18.0/dist/easymde.min.js"></script>
<script>
let easyMDE;
let currentMode = 'markdown';

document.addEventListener('DOMContentLoaded', function() {
  easyMDE = new EasyMDE({
    element: document.getElementById('content-editor'),
    spellChecker: false,
    placeholder: '在此编写内容...支持 Markdown 语法',
    status: ['lines', 'words', 'cursor'],
    styleSelectedText: false,
    toolbar: ['bold', 'italic', 'heading', '|', 'quote', 'unordered-list', 'ordered-list', '|', 'link', 'image', '|', 'preview', 'side-by-side', 'fullscreen', '|', 'guide'],
    minHeight: '400px',
    renderingConfig: {
      codeSyntaxHighlighting: true,
    },
  });

  const visualEditor = document.getElementById('visual-editor');
  const previewContent = document.getElementById('preview-content');

  const md = easyMDE.value();
  if (md) {
    visualEditor.innerHTML = markdownToVisualHTML(md);
  }
});

function switchEditor(mode) {
  currentMode = mode;

  document.getElementById('markdown-editor-wrap').style.display = mode === 'markdown' ? 'block' : 'none';
  document.getElementById('visual-editor-wrap').style.display = mode === 'visual' ? 'block' : 'none';
  document.getElementById('preview-wrap').style.display = mode === 'preview' ? 'block' : 'none';

  document.querySelectorAll('.editor-tab').forEach(t => t.classList.remove('active'));
  document.querySelector(`.editor-tab[data-mode="${mode}"]`).classList.add('active');

  if (mode === 'visual') {
    const md = easyMDE.value();
    document.getElementById('visual-editor').innerHTML = markdownToVisualHTML(md);
  }

  if (mode === 'markdown') {
    const html = document.getElementById('visual-editor').innerHTML;
    const md = visualHTMLToMarkdown(html);
    if (md.trim()) easyMDE.value(md);
  }

  if (mode === 'preview') {
    const md = easyMDE.value();
    document.getElementById('preview-content').innerHTML = easyMDE.options.previewRender ? easyMDE.options.previewRender(md) : simpleMarkdownPreview(md);
  }
}

document.getElementById('edit-form').addEventListener('submit', function() {
  if (currentMode === 'visual') {
    const html = document.getElementById('visual-editor').innerHTML;
    const md = visualHTMLToMarkdown(html);
    easyMDE.value(md);
  }
  currentMode = 'markdown';
});

function markdownToVisualHTML(md) {
  if (!md) return '';
  let html = md;
  html = html.replace(/^### (.+)$/gm, '<h3>$1</h3>');
  html = html.replace(/^## (.+)$/gm, '<h2>$1</h2>');
  html = html.replace(/^# (.+)$/gm, '<h1>$1</h1>');
  html = html.replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>');
  html = html.replace(/\*(.+?)\*/g, '<em>$1</em>');
  html = html.replace(/^- (.+)$/gm, '<li>$1</li>');
  html = html.replace(/((?:<li>.*<\/li>\s*)+)/g, '<ul>$1</ul>');
  html = html.replace(/^(\d+)\. (.+)$/gm, '<li>$2</li>');
  html = html.replace(/^> (.+)$/gm, '<blockquote>$1</blockquote>');
  html = html.replace(/^---$/gm, '<hr>');
  html = html.replace(/\n\n/g, '</p><p>');
  html = html.replace(/\n/g, '<br>');
  html = '<p>' + html + '</p>';
  html = html.replace(/<p><h([1-3])>/g, '<h$1>');
  html = html.replace(/<\/h([1-3])><\/p>/g, '</h$1>');
  html = html.replace(/<p><ul>/g, '<ul>');
  html = html.replace(/<\/ul><\/p>/g, '</ul>');
  html = html.replace(/<p><blockquote>/g, '<blockquote>');
  html = html.replace(/<\/blockquote><\/p>/g, '</blockquote>');
  html = html.replace(/<p><hr><\/p>/g, '<hr>');
  html = html.replace(/<p>\s*<\/p>/g, '<br>');
  return html;
}

function visualHTMLToMarkdown(html) {
  if (!html || html === '<br>' || html === '<p><br></p>') return '';
  let md = html;
  md = md.replace(/<h1>(.+?)<\/h1>/gi, '# $1\n\n');
  md = md.replace(/<h2>(.+?)<\/h2>/gi, '## $1\n\n');
  md = md.replace(/<h3>(.+?)<\/h3>/gi, '### $1\n\n');
  md = md.replace(/<strong>(.+?)<\/strong>/gi, '**$1**');
  md = md.replace(/<b>(.+?)<\/b>/gi, '**$1**');
  md = md.replace(/<em>(.+?)<\/em>/gi, '*$1*');
  md = md.replace(/<i>(.+?)<\/i>/gi, '*$1*');
  md = md.replace(/<li>(.+?)<\/li>/gi, '- $1\n');
  md = md.replace(/<\/ul>\s*<ul>/gi, '');
  md = md.replace(/<ul>([\s\S]*?)<\/ul>/gi, '$1');
  md = md.replace(/<ol>([\s\S]*?)<\/ol>/gi, '$1');
  md = md.replace(/<blockquote>(.+?)<\/blockquote>/gi, '> $1\n\n');
  md = md.replace(/<hr>/gi, '---\n\n');
  md = md.replace(/<p>/gi, '');
  md = md.replace(/<\/p>/gi, '\n\n');
  md = md.replace(/<br\s*\/?>/gi, '\n');
  md = md.replace(/&nbsp;/g, ' ');
  md = md.replace(/&amp;/g, '&');
  md = md.replace(/&lt;/g, '<');
  md = md.replace(/&gt;/g, '>');
  md = md.replace(/&quot;/g, '"');
  md = md.replace(/\n{3,}/g, '\n\n');
  md = md.trim();
  return md;
}

function simpleMarkdownPreview(md) {
  if (!md) return '<p>暂无内容</p>';
  return markdownToVisualHTML(md);
}

function visualCmd(cmd) {
  document.execCommand(cmd, false, null);
  document.getElementById('visual-editor').focus();
}

function visualHeading(level) {
  document.execCommand('formatBlock', false, 'h' + level);
  document.getElementById('visual-editor').focus();
}

function visualList(type) {
  document.execCommand(type === 'ol' ? 'insertOrderedList' : 'insertUnorderedList', false, null);
  document.getElementById('visual-editor').focus();
}

function visualQuote() {
  document.execCommand('formatBlock', false, 'blockquote');
  document.getElementById('visual-editor').focus();
}

function visualHR() {
  document.execCommand('insertHorizontalRule', false, null);
  document.getElementById('visual-editor').focus();
}
</script>

<?php
require __DIR__ . '/../includes/footer.php';
ob_end_flush();