<?php // Delete a post by POST id
require __DIR__ . '/../config/database.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    if ($id) {
        $s = $pdo->prepare("DELETE FROM posts WHERE id = ?");
        $s->execute([$id]);
    }
}
header("Location: posts.php");
exit;
