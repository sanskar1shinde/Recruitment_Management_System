<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Forgot Password | Recruitment Management System</title>

    <!-- Include Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

    <style>
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
        }

        main#main {
            width: 100%;
            height: 100%;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            background-image: url('assets/img/recruitment-cover.jpg');
            background-repeat: no-repeat;
            background-position: center center;
            background-attachment: fixed;
            background-size: cover;
        }

        #forgot-password {
            width: 40%;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .logo {
            margin: auto;
            font-size: 4rem;
            background: white;
            padding: 0.5em 0.7em;
            border-radius: 50%;
            color: #000000b3;
            display: flex;
            justify-content: center;
            align-items: center;
        }
    </style>
</head>

<body>
    <main id="main">
        <div id="forgot-password">
            <div class="text-center">
                <div class="logo">
                    <span class="fa fa-key"></span>
                </div>
                <h4>Forgot Password</h4>
            </div>

            <form action="reset_password.php" method="POST">
                <div class="form-group mb-3">
                    <label for="name">Enter your registered name</label>
                    <input type="text" id="name" name="name" class="form-control" required>
                </div>
                <div class="form-group mb-3">
                    <label for="username">Enter your username</label>
                    <input type="text" id="username" name="username" class="form-control" required>
                </div>
                <div class="form-group mb-3">
                    <label for="new_password">Enter New Password</label>
                    <input type="password" id="new_password" name="new_password" class="form-control" required>
                </div>
                <center>
                    <input type="submit" class="btn btn-primary" value="Update Password">
                    <a href="login.php" class="btn btn-secondary">Back</a>
                </center>
            </form>
        </div>
    </main>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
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
        // Hash the new password securely
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

        // Update the password
        $update_query = "UPDATE users SET password = '$hashed_password' WHERE name = '$name' AND username = '$username'";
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
