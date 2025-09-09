<?php
include('db_connect.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $new_password = mysqli_real_escape_string($conn, $_POST['new_password']);

    // Check if fields are empty
    if (empty($name) || empty($username) || empty($new_password)) {
        echo "<script>alert('All fields are required.'); window.history.back();</script>";
        exit();
    }

    // Validate user existence
    $query = "SELECT * FROM users WHERE name = '$name' AND username = '$username'";
    $result = mysqli_query($conn, $query);

    if (!$result) {
        die("<script>alert('Query failed: " . mysqli_error($conn) . "'); window.history.back();</script>");
    }

    if (mysqli_num_rows($result) > 0) {

        // Update the password
        $update_query = "UPDATE users SET password = '$new_password' WHERE name = '$name' AND username = '$username'";
        if (mysqli_query($conn, $update_query)) {
            echo "<script>alert('Password updated successfully.'); window.location.href='login.php';</script>";
        } else {
            echo "<script>alert('Error updating password. Please try again.'); window.history.back();</script>";
        }
    } else {
        echo "<script>alert('No user found with this name and username.'); window.history.back();</script>";
    }
}
?>
