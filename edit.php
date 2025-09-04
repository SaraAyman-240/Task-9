<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    die('You must log in first.');
}

$id = (int) $_SESSION['user_id'];

$res = mysqli_query($conn, "SELECT * FROM students WHERE id = $id LIMIT 1");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);

    if (isset($_POST['password']) && $_POST['password'] !== '') {
        $password = mysqli_real_escape_string($conn, $_POST['password']);
    } else {
        $password = mysqli_real_escape_string($conn, $student['password']);
    }

    $sql = "UPDATE students SET name='$name', password='$password' WHERE id=$id";
    if (mysqli_query($conn, $sql)) {
        $_SESSION['username'] = $name; 
        echo 'Updated.'

        /
        $res = mysqli_query($conn, "SELECT * FROM students WHERE id = $id ");
        $student = mysqli_fetch_assoc($res);
    } else {
        echo 'Error: ' . mysqli_error($conn);
    }
}
?>
<form method="post">
  Name:
  <input type="text" name="name" value="<?= htmlspecialchars($student['name']) ?>" required><br>
  New Password (leave blank to keep current):
  <input type="password" name="password"><br>
  <button type="submit">Update</button>
</form>
