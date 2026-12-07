<?php
// Admin page: add projects, see them, delete them, and read messages. Only the admin can open this.
require 'includes/db.php';
require_admin();

$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Create: add a new project
    if (isset($_POST['add_project'])) {
        $project_title = trim($_POST['title']);
        $description = trim($_POST['description']);
        $category = $_POST['category'];

        // Only accept categories from our own list ($colours is in includes/db.php)
        if ($project_title == '' || $description == '' || !isset($colours[$category])) {
            $message = 'Please fill in every field.';
        } else {
            $stmt = $pdo->prepare('INSERT INTO portfolio_items (title, category, description, color_a, color_b) VALUES (?, ?, ?, ?, ?)');
            $stmt->execute([$project_title, $category, $description, $colours[$category][0], $colours[$category][1]]);
            $message = 'Project added.';
        }
    }

    // Delete a project
    if (isset($_POST['delete_project'])) {
        $stmt = $pdo->prepare('DELETE FROM portfolio_items WHERE id = ?');
        $stmt->execute([$_POST['delete_project']]);
        $message = 'Project deleted.';
    }

    // Delete a message
    if (isset($_POST['delete_message'])) {
        $stmt = $pdo->prepare('DELETE FROM messages WHERE id = ?');
        $stmt->execute([$_POST['delete_message']]);
        $message = 'Message deleted.';
    }
}

// Read: get everything to show on the page
$projects = $pdo->query('SELECT * FROM portfolio_items ORDER BY id DESC')->fetchAll();
$messages = $pdo->query('SELECT * FROM messages ORDER BY id DESC')->fetchAll();

$title = 'Admin';
require 'includes/header.php';
?>
<h1 class="mb-4">Admin</h1>
<?php if ($message != '') { ?><div class="alert alert-info"><?= e($message) ?></div><?php } ?>

<h2 class="h4 mb-3">Add a project</h2>
<form method="post" class="check mb-5">
  <div class="row g-3">
    <div class="col-md-4">
      <label class="form-label" for="title">Title</label>
      <input class="form-control" id="title" name="title" maxlength="80" required>
      <div class="invalid-feedback">Please enter a title.</div>
    </div>
    <div class="col-md-3">
      <label class="form-label" for="category">Category</label>
      <select class="form-select" id="category" name="category">
        <?php foreach ($colours as $c => $pair) { ?><option><?= e($c) ?></option><?php } ?>
      </select>
    </div>
    <div class="col-md-5">
      <label class="form-label" for="description">Description</label>
      <input class="form-control" id="description" name="description" maxlength="255" required>
      <div class="invalid-feedback">Please enter a description.</div>
    </div>
  </div>
  <button class="btn btn-brand mt-3" name="add_project" value="1" type="submit">Add project</button>
</form>

<h2 class="h4 mb-3">Projects</h2>
<div class="table-responsive mb-5">
  <table class="table align-middle">
    <thead><tr><th>Title</th><th>Category</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach ($projects as $p) { ?>
      <tr>
        <td><?= e($p['title']) ?></td>
        <td><?= e($p['category']) ?></td>
        <td>
          <a class="btn btn-sm btn-outline-brand" href="edit_project.php?id=<?= (int)$p['id'] ?>">Edit</a>
          <form method="post" class="d-inline delete">
            <button class="btn btn-sm btn-outline-danger" name="delete_project" value="<?= (int)$p['id'] ?>">Delete</button>
          </form>
        </td>
      </tr>
    <?php } ?>
    </tbody>
  </table>
</div>

<h2 class="h4 mb-3">Messages</h2>
<?php if (count($messages) == 0) { ?><p class="text-muted-gg">No messages yet.</p><?php } ?>
<?php foreach ($messages as $m) { ?>
  <div class="card gg-card mb-3"><div class="card-body">
    <strong><?= e($m['name']) ?></strong> (<?= e($m['email']) ?>)
    <div class="small text-muted-gg"><?= e($m['created_at']) ?></div>
    <p class="mt-2"><?= nl2br(e($m['message'])) ?></p>
    <form method="post" class="delete">
      <button class="btn btn-sm btn-outline-danger" name="delete_message" value="<?= (int)$m['id'] ?>">Delete</button>
    </form>
  </div></div>
<?php } ?>
<?php require 'includes/footer.php'; ?>
