<?php // Admin dashboard
require __DIR__ . '/../config/database.php';
$cats = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
$posts = $pdo->query("SELECT COUNT(*) FROM posts")->fetchColumn();
$base = '../';
$pageTitle = 'Admin Dashboard';
include(__DIR__ . '/../includes/header.php');
?>
<h1 class="mb-4">Admin Dashboard</h1>
<div class="row g-3 mb-4">
  <div class="col-12 col-md-6">
    <div class="card text-center shadow-sm"><div class="card-body">
      <h5>Categories</h5><p class="display-5"><?= (int)$cats ?></p>
    </div></div>
  </div>
  <div class="col-12 col-md-6">
    <div class="card text-center shadow-sm"><div class="card-body">
      <h5>Posts</h5><p class="display-5"><?= (int)$posts ?></p>
    </div></div>
  </div>
</div>
<a href="categories.php" class="btn btn-primary">Manage Categories</a>
<a href="add_post.php" class="btn btn-success">Add Post</a>
<a href="posts.php" class="btn btn-secondary">All Posts</a>
<?php include(__DIR__ . '/../includes/footer.php'); ?>
