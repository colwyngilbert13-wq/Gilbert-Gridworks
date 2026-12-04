<?php
// Admin page: add a new portfolio project (the C in CRUD: Create).
require 'includes/db.php';
require_admin();
require 'includes/options.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $project_title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $category = $_POST['category'];
    $scheme = $_POST['colours'];

    // Only accept categories and colour schemes from our own lists
    if ($project_title == '' || $description == '' || !in_array($category, $categories) || !isset($colours[$scheme])) {
        $message = 'Please fill in every field.';
    } else {
        $stmt = $pdo->prepare('INSERT INTO portfolio_items (title, category, description, color_a, color_b) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([$project_title, $category, $description, $colours[$scheme][0], $colours[$scheme][1]]);
        header('Location: admin.php');
        exit;
    }
}

$title = 'Add a project';
require 'includes/header.php';
?>
<div class="row justify-content-center"><div class="col-lg-7">
  <h1 class="mb-4">Add a project</h1>
  <?php if ($message != '') { ?><div class="alert alert-danger"><?= e($message) ?></div><?php } ?>
  <form method="post" class="check">
    <div class="mb-3">
      <label class="form-label" for="title">Title</label>
      <input class="form-control" id="title" name="title" maxlength="80" required>
      <div class="invalid-feedback">Please enter a title.</div>
    </div>
    <div class="mb-3">
      <label class="form-label" for="category">Category</label>
      <select class="form-select" id="category" name="category">
        <?php foreach ($categories as $c) { ?><option><?= e($c) ?></option><?php } ?>
      </select>
    </div>
    <div class="mb-3">
      <label class="form-label" for="description">Description</label>
      <input class="form-control" id="description" name="description" maxlength="255" required>
      <div class="invalid-feedback">Please enter a description.</div>
    </div>
    <div class="mb-3">
      <label class="form-label" for="colours">Colours</label>
      <select class="form-select" id="colours" name="colours">
        <?php foreach ($colours as $name => $pair) { ?><option><?= e($name) ?></option><?php } ?>
      </select>
    </div>
    <button class="btn btn-brand" type="submit">Add project</button>
    <a class="btn btn-outline-brand" href="admin.php">Cancel</a>
  </form>
</div></div>
<?php require 'includes/footer.php'; ?>
