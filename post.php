<?php // Single post page
require __DIR__ . '/config/database.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$post = false;
if ($id) {
    $s = $pdo->prepare("SELECT p.title, p.content, p.created_at, c.name FROM posts p JOIN categories c ON p.category_id = c.id WHERE p.id = ? AND p.status = 'published'");
    $s->execute([$id]);
    $post = $s->fetch(PDO::FETCH_ASSOC);
}
$base = '';
$pageTitle = $post ? $post['title'] : 'Post not found';
include(__DIR__ . '/includes/header.php');
?>
<?php if (!$post): ?>
  <div class="alert alert-danger">Post not found.</div>
  <a href="index.php" class="btn btn-secondary">Back to Home</a>
<?php else: ?>
  <div class="card shadow-sm">
    <div class="card-body">
      <span class="badge bg-warning text-dark mb-2"><?= htmlspecialchars($post['name']) ?></span>
      <h1 class="card-title"><?= htmlspecialchars($post['title']) ?></h1>
      <p class="text-muted"><?= htmlspecialchars($post['created_at']) ?></p>
      <p><?= nl2br(htmlspecialchars($post['content'])) ?></p>
      <a href="index.php" class="btn btn-secondary">Back to Home</a>
    </div>
  </div>
<?php endif; ?>
<?php include(__DIR__ . '/includes/footer.php'); ?>
