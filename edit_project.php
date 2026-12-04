<?php
// Admin page: change an existing project (the U in CRUD: Update).
require 'includes/db.php';
require_admin();
require 'includes/options.php';

// Which project? The id comes from the link: edit_project.php?id=3
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM portfolio_items WHERE id = ?');
$stmt->execute([$id]);
$project = $stmt->fetch();
if (!$project) { die('Project not found.'); }

$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $project_title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $category = $_POST['category'];
    $scheme = $_POST['colours'];

    if ($project_title == '' || $description == '' || !in_array($category, $categories) || !isset($colours[$scheme])) {
        $message = 'Please fill in every field.';
    } else {
        $stmt = $pdo->prepare('UPDATE portfolio_items SET title = ?, category = ?, description = ?, color_a = ?, color_b = ? WHERE id = ?');
        $stmt->execute([$project_title, $category, $description, $colours[$scheme][0], $colours[$scheme][1], $id]);
        header('Location: admin.php');
        exit;
    }
}

$title = 'Edit project';
require 'includes/header.php';
?>
<div class="row justify-content-center"><div class="col-lg-7">
  <h1 class="mb-4">Edit project</h1>
  <?php if ($message != '') { ?><div class="alert alert-danger"><?= e($message) ?></div><?php } ?>
  <form method="post" class="check">
    <div class="mb-3">
      <label class="form-label" for="title">Title</label>
      <input class="form-control" id="title" name="title" maxlength="80" required value="<?= e($project['title']) ?>">
      <div class="invalid-feedback">Please enter a title.</div>
    </div>
    <div class="mb-3">
      <label class="form-label" for="category">Category</label>
      <select class="form-select" id="category" name="category">
        <?php foreach ($categories as $c) { ?>
          <option <?php if ($c == $project['category']) echo 'selected'; ?>><?= e($c) ?></option>
        <?php } ?>
      </select>
    </div>
    <div class="mb-3">
      <label class="form-label" for="description">Description</label>
      <input class="form-control" id="description" name="description" maxlength="255" required value="<?= e($project['description']) ?>">
      <div class="invalid-feedback">Please enter a description.</div>
    </div>
    <div class="mb-3">
      <label class="form-label" for="colours">Colours (pick again to keep or change)</label>
      <select class="form-select" id="colours" name="colours">
        <?php foreach ($colours as $name => $pair) { ?><option><?= e($name) ?></option><?php } ?>
      </select>
    </div>
    <button class="btn btn-brand" type="submit">Save changes</button>
    <a class="btn btn-outline-brand" href="admin.php">Cancel</a>
  </form>
</div></div>
<?php require 'includes/footer.php'; ?>
