<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    die('You must log in first.');
}

$id = (int) $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $sql = "UPDATE users SET username='$username' WHERE id=$id";

    if (mysqli_query($conn, $sql)) {
        $_SESSION['username'] = $username;
        echo 'Username updated.';
    } else {
        echo 'Error: ' . mysqli_error($conn);
    }
}
?>
<form method="post">
  New Username:
  <input type="text" name="username" required><br>
  <button type="submit">Update Username</button>
</form>
