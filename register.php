
<?php
session_start();
include 'db_connection.php';

// Handle registration form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'] ?? '';
    $address = $_POST['address'] ?? '';
    $pincode = $_POST['pincode'] ?? '';
    $dob = $_POST['dob'] ?? '';
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    // Upload Picture
    $picture = 'default.jpg';
    if (!empty($_FILES['picture']['name'])) {
        $uploadDir = 'User/uploads/';
        $picture = $uploadDir . basename($_FILES['picture']['name']);
        move_uploaded_file($_FILES['picture']['tmp_name'], $picture);
    }

    // Insert into the database
    $stmt = $con->prepare("INSERT INTO users (name, email, phone, picture, address, pincode, dob, password) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssss", $name, $email, $phone, $picture, $address, $pincode, $dob, $password);
    $stmt->execute();
    $stmt->close();
    $con->close();

    header("Location: login.php");
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Registration</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<style>
    /* Background Styling */
    body {
        background: linear-gradient(to right, #6a11cb, #2575fc);
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        color: #fff;
    }
    .card {
        border-radius: 15px;
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
    }
    .form-control:focus {
        border-color: #6a11cb;
        box-shadow: 0 0 8px rgba(106, 17, 203, 0.8);
    }
</style>
<body>

<div class="container d-flex justify-content-center align-items-center min-vh-100">
    <div class="card p-4" style="max-width: 700px; width: 100%;">
    
        <div class="card-body">
            <h3 class="text-center mb-4"><i class="bi bi-person-plus-fill me-2"></i> User Registration</h3>

            <form action="register.php" method="POST" enctype="multipart/form-data">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control shadow-none" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control shadow-none" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Phone</label>
                        <input 
                            type="tel" 
                            name="phone" 
                            id="phone" 
                            class="form-control shadow-none" 
                            maxlength="12" 
                            minlength="10"
                            placeholder="+91XXXXXXXXXX or XXXXXXXXXX"
                            pattern="(\+91[0-9]{10}|[0-9]{10})"
                            required
                            title="Phone number must be 10 digits or +91 followed by 10 digits"
                        >
                        <div id="phoneError" class="text-danger mt-1" style="display:none;">Invalid phone number format!</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Picture</label>
                        <input type="file" name="picture" class="form-control shadow-none" required>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">Address</label>
                        <textarea name="address" class="form-control shadow-none" rows="2" required></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Pincode</label>
                        <input type="text" name="pincode" class="form-control shadow-none" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Date of Birth</label>
                        <input type="date" name="dob" class="form-control shadow-none" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control shadow-none" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Confirm Password</label>
                        <input type="password" name="confirm_password" class="form-control shadow-none" required>
                    </div>
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <!-- Back Button -->
                    <button type="button" class="btn btn-outline-secondary" onclick="history.back()">← Back</button>

                    <!-- Register Button -->
                    <button type="submit" class="btn btn-success">REGISTER</button>
                </div>
            </form>

            <div class="text-center mt-3">
                <p>Already have an account? <a href="login.php" class="text-decoration-none">Login</a></p>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Real-time validation with JavaScript
    document.getElementById('phone').addEventListener('input', function () {
        const phoneInput = this.value.trim();
        const phoneError = document.getElementById('phoneError');
        
        const phonePattern = /^(\+91[0-9]{10}|[0-9]{10})$/;  // Regex for +91XXXXXXXXXX or 10 digits

        if (phonePattern.test(phoneInput)) {
            this.classList.remove('is-invalid');
            this.classList.add('is-valid');
            phoneError.style.display = 'none';
        } else {
            this.classList.remove('is-valid');
            this.classList.add('is-invalid');
            phoneError.style.display = 'block';
        }
    });
</script>
</body>
</html>
