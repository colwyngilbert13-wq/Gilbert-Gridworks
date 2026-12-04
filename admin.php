<?php
// Admin page: see all projects and messages, and delete them. Only the admin can open this.
require 'includes/db.php';
require_admin();

$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['delete_project'])) {
        $stmt = $pdo->prepare('DELETE FROM portfolio_items WHERE id = ?');
        $stmt->execute([$_POST['delete_project']]);
        $message = 'Project deleted.';
    }
    if (isset($_POST['delete_message'])) {
        $stmt = $pdo->prepare('DELETE FROM messages WHERE id = ?');
        $stmt->execute([$_POST['delete_message']]);
        $message = 'Message deleted.';
    }
}

$projects = $pdo->query('SELECT * FROM portfolio_items ORDER BY id DESC')->fetchAll();
$messages = $pdo->query('SELECT * FROM messages ORDER BY id DESC')->fetchAll();

$title = 'Admin';
require 'includes/header.php';
?>
<h1 class="mb-4">Admin</h1>
<?php if ($message != '') { ?><div class="alert alert-info"><?= e($message) ?></div><?php } ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h2 class="h4 mb-0">Projects</h2>
  <a class="btn btn-brand" href="add_project.php">Add a project</a>
</div>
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
