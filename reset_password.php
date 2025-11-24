<?php include 'db_connection.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forgot Password</title>
    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
        }
        .container {
            margin-top: 80px;
            max-width: 500px;
        }
        .form-box {
            padding: 30px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 0 12px rgba(0, 0, 0, 0.1);
        }
        .form-title {
            font-weight: bold;
            font-size: 24px;
            margin-bottom: 20px;
            text-align: center;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="form-box">
        <div class="form-title">Forgot Password</div>
        <form method="POST" class="mb-3">
            <div class="mb-3">
                <label for="email" class="form-label">Registered Email address</label>
                <input type="email" name="email" id="email" class="form-control" placeholder="Enter your email"
                       value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Verify Email</button>
        </form>

        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'];

            $sql = "SELECT * FROM users WHERE email = '$email'";
            $result = $con->query($sql);

            if ($result->num_rows > 0) {
                // Show password reset form
                echo "
                <form method='POST' action='update_password.php'>
                    <input type='hidden' name='email' value='" . htmlspecialchars($email) . "'>
                    <div class='mb-3'>
                        <label for='new_password' class='form-label'>Enter New Password</label>
                        <input type='password' name='new_password' id='new_password' class='form-control' placeholder='New Password' required>
                    </div>
                    <button type='submit' class='btn btn-success w-100'>Reset Password</button>
                </form>
                ";
            } else {
                echo "<div class='alert alert-danger mt-3'>❌ Email not found!</div>";
            }
        }
        ?>
    </div>
</div>

<!-- Bootstrap JS (optional) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
