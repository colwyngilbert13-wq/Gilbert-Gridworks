<?php
// Login page: finds the user, then checks the password against the saved hash.
require 'includes/db.php';

if (isset($_SESSION['user_id'])) { header('Location: index.php'); exit; }   // already logged in

$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
    $stmt->execute([trim($_POST['username'])]);
    $found = $stmt->fetch();

    // password_verify() compares what was typed with the hashed password in the database
    if ($found && password_verify($_POST['password'], $found['password_hash'])) {
        session_regenerate_id(true);               // new session id for safety
        $_SESSION['user_id'] = $found['id'];
        $_SESSION['is_admin'] = $found['is_admin'];
        header('Location: index.php');
        exit;
    }
    $message = 'Wrong username or password. Try again.';
}

$title = 'Log in';
require 'includes/header.php';
?>
<div class="row justify-content-center"><div class="col-md-6 col-lg-4">
  <h1 class="h3 mb-4">Log in to Gilbert Gridworks</h1>
  <?php if ($message != '') { ?><div class="alert alert-danger"><?= e($message) ?></div><?php } ?>
  <form method="post" class="check">
    <div class="mb-3">
      <label class="form-label" for="username">Username</label>
      <input class="form-control" id="username" name="username" required>
      <div class="invalid-feedback">Please enter your username.</div>
    </div>
    <div class="mb-3">
      <label class="form-label" for="password">Password</label>
      <input class="form-control" type="password" id="password" name="password" required>
      <div class="invalid-feedback">Please enter your password.</div>
    </div>
    <button class="btn btn-brand w-100" type="submit">Log in</button>
  </form>
  <p class="mt-3 text-muted-gg">New here? <a href="register.php">Create an account</a></p>
</div></div>
<?php require 'includes/footer.php'; ?>
