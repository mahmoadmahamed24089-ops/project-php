<?php // Page header with navbar (set $base before including) ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars(isset($pageTitle) ? $pageTitle . ' - SchoolLife' : 'SchoolLife - School Activities Portal') ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background: #fff8f0; }
    .navbar, footer { background: #6f42c1 !important; }
    .card { height: 100%; }
  </style>
</head>
<body>
<nav class="navbar navbar-expand-md navbar-dark mb-4">
  <div class="container">
    <a class="navbar-brand" href="<?= $base ?>index.php">SchoolLife</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="menu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="<?= $base ?>index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= $base ?>admin/index.php">Admin Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= $base ?>admin/categories.php">Categories</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= $base ?>admin/add_post.php">Add Post</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= $base ?>admin/posts.php">All Posts</a></li>
      </ul>
    </div>
  </div>
</nav>
<div class="container">
