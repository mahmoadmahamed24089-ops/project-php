<?php // Add a new post
require __DIR__ . '/../config/database.php';
$err = '';
$title = '';
$content = '';
$cid = 0;
$status = 'published';
$cats = $pdo->query("SELECT id, name FROM categories ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $cid = (int)($_POST['category_id'] ?? 0);
    $status = $_POST['status'] ?? '';
    if ($title === '' || $content === '' || !in_array($cid, array_column($cats, 'id')) || !in_array($status, ['published', 'draft'])) {
        $err = 'Please fill in all fields.';
    } else {
        $s = $pdo->prepare("INSERT INTO posts (title, content, category_id, status) VALUES (?, ?, ?, ?)");
        $s->execute([$title, $content, $cid, $status]);
        header("Location: posts.php");
        exit;
    }
}
$base = '../';
$pageTitle = 'Add Post';
include(__DIR__ . '/../includes/header.php');
?>
<h1 class="mb-4">Add Post</h1>
<?php if ($err != ''): ?>
  <div class="alert alert-danger"><?= htmlspecialchars($err) ?></div>
<?php endif; ?>
<form method="post">
  <div class="mb-3">
    <label class="form-label">Title</label>
    <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($title) ?>">
  </div>
  <div class="mb-3">
    <label class="form-label">Content</label>
    <textarea name="content" rows="5" class="form-control"><?= htmlspecialchars($content) ?></textarea>
  </div>
  <div class="row">
    <div class="col-12 col-md-6 mb-3">
      <label class="form-label">Category</label>
      <select name="category_id" class="form-select">
        <option value="">-- Choose --</option>
        <?php foreach ($cats as $c): ?>
        <option value="<?= (int)$c['id'] ?>" <?= $cid == $c['id'] ? 'selected' : '' ?>><?= htmlspecialchars($c['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-12 col-md-6 mb-3">
      <label class="form-label">Status</label>
      <select name="status" class="form-select">
        <option value="published" <?= $status == 'published' ? 'selected' : '' ?>>Published</option>
        <option value="draft" <?= $status == 'draft' ? 'selected' : '' ?>>Draft</option>
      </select>
    </div>
  </div>
  <button type="submit" class="btn btn-success">Save Post</button>
  <a href="posts.php" class="btn btn-secondary">Cancel</a>
</form>
<?php include(__DIR__ . '/../includes/footer.php'); ?>
