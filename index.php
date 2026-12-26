<?php // Home page: published posts
require __DIR__ . '/config/database.php';
$posts = $pdo->query("SELECT p.id, p.title, p.content, c.name FROM posts p JOIN categories c ON p.category_id = c.id WHERE p.status = 'published' ORDER BY p.created_at DESC, p.id DESC")->fetchAll(PDO::FETCH_ASSOC);
$base = '';
$pageTitle = 'Home';
include(__DIR__ . '/includes/header.php');
?>
<h1 class="mb-4">School News &amp; Activities</h1>
<?php if (count($posts) == 0): ?>
  <div class="alert alert-info">No posts yet. Please come back soon!</div>
<?php else: ?>
<div class="row g-3">
  <?php foreach ($posts as $p): ?>
  <div class="col-12 col-md-6 col-lg-4">
    <div class="card shadow-sm">
      <div class="card-body">
        <span class="badge bg-warning text-dark mb-2"><?= htmlspecialchars($p['name']) ?></span>
        <h5 class="card-title"><?= htmlspecialchars($p['title']) ?></h5>
        <p class="card-text"><?= htmlspecialchars(mb_strlen($p['content']) > 90 ? mb_substr($p['content'], 0, 90) . '...' : $p['content']) ?></p>
        <a href="post.php?id=<?= (int)$p['id'] ?>" class="btn btn-dark btn-sm">Read More</a>
      </div>
    </div>
  </div>
  <?php endforeach; ?>
</div>
<?php endif; ?>
<?php include(__DIR__ . '/includes/footer.php'); ?>
