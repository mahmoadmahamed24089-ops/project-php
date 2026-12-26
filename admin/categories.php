<?php // Add and list categories
require __DIR__ . '/../config/database.php';
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    if ($name === '' || $desc === '') {
        $err = 'Please fill in all fields.';
    } else {
        $s = $pdo->prepare("INSERT INTO categories (name, description) VALUES (?, ?)");
        $s->execute([$name, $desc]);
        header("Location: categories.php");
        exit;
    }
}
$cats = $pdo->query("SELECT id, name, description FROM categories ORDER BY id")->fetchAll(PDO::FETCH_ASSOC);
$base = '../';
$pageTitle = 'Categories';
include(__DIR__ . '/../includes/header.php');
?>
<h1 class="mb-4">Categories</h1>
<?php if ($err != ''): ?>
  <div class="alert alert-danger"><?= htmlspecialchars($err) ?></div>
<?php endif; ?>
<form method="post" class="row g-2 mb-4">
  <div class="col-12 col-md-4">
    <input type="text" name="name" class="form-control" placeholder="Name">
  </div>
  <div class="col-12 col-md-6">
    <input type="text" name="description" class="form-control" placeholder="Description">
  </div>
  <div class="col-12 col-md-2">
    <button type="submit" class="btn btn-primary w-100">Add</button>
  </div>
</form>
<div class="table-responsive">
  <table class="table table-striped">
    <thead><tr><th>ID</th><th>Name</th><th>Description</th></tr></thead>
    <tbody>
      <?php foreach ($cats as $c): ?>
      <tr>
        <td><?= (int)$c['id'] ?></td>
        <td><?= htmlspecialchars($c['name']) ?></td>
        <td><?= htmlspecialchars($c['description']) ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php include(__DIR__ . '/../includes/footer.php'); ?>
