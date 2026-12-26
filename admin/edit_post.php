<?php // Edit an existing post
require __DIR__ . '/../config/database.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$post = false;
if ($id) {
    $s = $pdo->prepare("SELECT id, title, content, category_id, status FROM posts WHERE id = ?");
    $s->execute([$id]);
    $post = $s->fetch(PDO::FETCH_ASSOC);
}
$cats = $pdo->query("SELECT id, name FROM categories ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
$err = '';
if ($post && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $post['title'] = trim($_POST['title'] ?? '');
    $post['content'] = trim($_POST['content'] ?? '');
    $post['category_id'] = (int)($_POST['category_id'] ?? 0);
    $post['status'] = $_POST['status'] ?? '';
    if ($post['title'] === '' || $post['content'] === '' || !in_array($post['category_id'], array_column($cats, 'id')) || !in_array($post['status'], ['published', 'draft'])) {
        $err = 'Please fill in all fields.';
    } else {
        $s = $pdo->prepare("UPDATE posts SET title = ?, content = ?, category_id = ?, status = ? WHERE id = ?");
        $s->execute([$post['title'], $post['content'], $post['category_id'], $post['status'], $id]);
        header("Location: posts.php");
        exit;
    }
}
$base = '../';
$pageTitle = 'Edit Post';
include(__DIR__ . '/../includes/header.php');
?>
<h1 class="mb-4">Edit Post</h1>
<?php if (!$post): ?>
  <div class="alert alert-danger">Post not found.</div>
  <a href="posts.php" class="btn btn-secondary">Back to Posts</a>
<?php else: ?>
<?php if ($err != ''): ?>
  <div class="alert alert-danger"><?= htmlspecialchars($err) ?></div>
<?php endif; ?>
<form method="post" action="edit_post.php?id=<?= (int)$id ?>">
  <div class="mb-3">
    <label class="form-label">Title</label>
    <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($post['title']) ?>">
  </div>
  <div class="mb-3">
    <label class="form-label">Content</label>
    <textarea name="content" rows="5" class="form-control"><?= htmlspecialchars($post['content']) ?></textarea>
  </div>
  <div class="row">
    <div class="col-12 col-md-6 mb-3">
      <label class="form-label">Category</label>
      <select name="category_id" class="form-select">
        <option value="">-- Choose --</option>
        <?php foreach ($cats as $c): ?>
        <option value="<?= (int)$c['id'] ?>" <?= $post['category_id'] == $c['id'] ? 'selected' : '' ?>><?= htmlspecialchars($c['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-12 col-md-6 mb-3">
      <label class="form-label">Status</label>
      <select name="status" class="form-select">
        <option value="published" <?= $post['status'] == 'published' ? 'selected' : '' ?>>Published</option>
        <option value="draft" <?= $post['status'] == 'draft' ? 'selected' : '' ?>>Draft</option>
      </select>
    </div>
  </div>
  <button type="submit" class="btn btn-primary">Update Post</button>
  <a href="posts.php" class="btn btn-secondary">Cancel</a>
</form>
<?php endif; ?>
<?php include(__DIR__ . '/../includes/footer.php'); ?>
