<?php // List all posts
require __DIR__ . '/../config/database.php';
$posts = $pdo->query("SELECT p.id, p.title, p.status, p.created_at, c.name FROM posts p JOIN categories c ON p.category_id = c.id ORDER BY p.id DESC")->fetchAll(PDO::FETCH_ASSOC);
$base = '../';
$pageTitle = 'All Posts';
include(__DIR__ . '/../includes/header.php');
?>
<h1 class="mb-4">All Posts</h1>
<a href="add_post.php" class="btn btn-success mb-3">Add Post</a>
<div class="table-responsive">
  <table class="table table-striped align-middle">
    <thead><tr><th>ID</th><th>Title</th><th>Category</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead>
    <tbody>
      <?php foreach ($posts as $p): ?>
      <tr>
        <td><?= (int)$p['id'] ?></td>
        <td><?= htmlspecialchars($p['title']) ?></td>
        <td><?= htmlspecialchars($p['name']) ?></td>
        <td><?= htmlspecialchars($p['status']) ?></td>
        <td><?= htmlspecialchars($p['created_at']) ?></td>
        <td>
          <a href="edit_post.php?id=<?= (int)$p['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
          <form method="post" action="delete_post.php" class="d-inline" onsubmit="return confirm('Delete this post?')">
            <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php include(__DIR__ . '/../includes/footer.php'); ?>
