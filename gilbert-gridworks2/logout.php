<?php
// Logs the user out and goes back to the login page.
session_start();
session_destroy();
header('Location: login.php');
exit;
