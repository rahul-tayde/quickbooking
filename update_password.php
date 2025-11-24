<?php include 'db_connection.php'; ?>
<?php include 'req/config.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Password Reset</title>
    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $new_password = $_POST['new_password'];

    // Hash the password securely
    $hashed_password = password_hash($new_password, PASSWORD_BCRYPT);

    // Update password in database
    $sql = "UPDATE users SET password = '$hashed_password' WHERE email = '$email'";

    if ($con->query($sql) === TRUE) {
        echo "
        <script>
            alert('✅ Password updated successfully! Click OK to login.');
            window.location.href = 'login.php';
        </script>";
    } else {
        echo "
        <div class='alert alert-danger text-center mt-5'>
            ❌ Error updating password. Please try again.
        </div>";
    }
}
?>

</body>
</html>
