<?php
// Register page: checks the form, hashes the password and saves the new user.
require 'includes/db.php';

$message = '';
$username = $email = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if ($username == '' || strlen($username) > 40) {
        $message = 'Enter a username (40 characters or fewer).';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Enter a valid email address.';
    } elseif (strlen($password) < 8) {
        $message = 'Your password needs at least 8 characters.';
    } else {
        // Is the username or email already taken?
        $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ? OR email = ?');
        $stmt->execute([$username, $email]);

        if ($stmt->fetch()) {
            $message = 'That username or email is already registered.';
        } else {
            // The very first account becomes the admin. Everyone after is a normal user.
            $count = $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
            $is_admin = ($count == 0) ? 1 : 0;

            // password_hash() scrambles the password so the real one is never stored
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('INSERT INTO users (username, email, password_hash, is_admin) VALUES (?, ?, ?, ?)');
            $stmt->execute([$username, $email, $hash, $is_admin]);
            $message = 'Account created! You can log in now.';
            $username = $email = '';
        }
    }
}

$title = 'Create account';
require 'includes/header.php';
?>
<div class="row justify-content-center"><div class="col-md-6 col-lg-4">
  <h1 class="h3 mb-4">Create your account</h1>
  <?php if ($message != '') { ?><div class="alert alert-info"><?= e($message) ?></div><?php } ?>
  <form method="post" class="check">
    <div class="mb-3">
      <label class="form-label" for="username">Username</label>
      <input class="form-control" id="username" name="username" required value="<?= e($username) ?>">
      <div class="invalid-feedback">Please choose a username.</div>
    </div>
    <div class="mb-3">
      <label class="form-label" for="email">Email</label>
      <input class="form-control" type="email" id="email" name="email" required value="<?= e($email) ?>">
      <div class="invalid-feedback">Please enter your email.</div>
    </div>
    <div class="mb-3">
      <label class="form-label" for="password">Password (8+ characters)</label>
      <input class="form-control" type="password" id="password" name="password" required>
      <div class="invalid-feedback">Please choose a password.</div>
    </div>
    <button class="btn btn-brand w-100" type="submit">Create account</button>
  </form>
  <p class="mt-3 text-muted-gg">Already registered? <a href="login.php">Log in</a></p>
</div></div>
<?php require 'includes/footer.php'; ?>
