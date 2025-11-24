
<?php
session_start();
include 'db_connection.php';

// Redirect if user already logged in
if (isset($_SESSION['user_email'])) {
    header("Location: index.php");
    exit;
}

$error = "";  // Error message holder

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (!empty($email) && !empty($password)) {
        $stmt = $con->prepare("SELECT id, email, password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();

            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_email'] = $user['email'];
                header("Location: index.php");  // Redirect after login
                exit;
            } else {
                $error = "Invalid password. Please try again.";
            }
        } else {
            $error = "No account found with this email.";
        }

        $stmt->close();
    } else {
        $error = "Please enter both email and password.";
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QUICKBOOKING - User Login</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<style>
@media (max-width: 576px) {
    .card {
        min-width: 90%;
    }
}
</style>
<body>
    

<div class="container d-flex justify-content-center align-items-center min-vh-100">
    <div class="card shadow-lg p-4" style="max-width: 400px; width: 100%;">
        <div class="d-flex justify-content-between mt-4">
            <!-- Back Button -->
            <button type="button" class="btn btn-outline-secondary" onclick="history.back()">← Back</button>
        </div>
        <div class="card-body">
            <h5 class="card-title text-center mb-4">
                <i class="bi bi-person-circle fs-3 me-2"></i> User Login
            </h5>

            <!-- Display Error Message -->
            <?php if (!empty($error)) : ?>
                <div class="alert alert-danger" role="alert">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form action="login.php" method="POST">
                <div class="mb-3">
                    <label class="form-label">Email address</label>
                    <input type="email" name="email" class="form-control shadow-none" required>
                </div>
                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control shadow-none" required>
                </div>
                <div class="d-flex align-items-center justify-content-between">
                    <button type="submit" class="btn btn-dark shadow-none">Login</button>
                    <a href="reset_password.php" class="text-secondary text-decoration-none">Forgot Password?</a>
                </div>
            </form>
            <div class="d-flex justify-content-center mt-4">
                    <!-- Register Button -->
                    <a href="register.php">
                        <button type="btn" class="btn btn-success">REGISTER</button>
                    </a>
                </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>


</body>
</html>

