<?php
session_start();
include 'db_connection.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$stmt = $con->prepare("SELECT name, email, phone, picture, address FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

$message = ""; // To display success or error messages

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_email = trim($_POST['email']);
    $new_phone = trim($_POST['phone']);
    $new_address = trim($_POST['address']);
    $new_password = trim($_POST['password']);

    // Validation
    if (!filter_var($new_email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email format!";
    } elseif (!preg_match('/^\d{10}$/', $new_phone)) {
        $message = "Invalid phone number!";
    } else {
        // Update query
        $query = "UPDATE users SET email = ?, phone = ?, address = ? WHERE id = ?";
        if (!empty($new_password)) {
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $query = "UPDATE users SET email = ?, phone = ?, address = ?, password = ? WHERE id = ?";
        }

        $stmt = $con->prepare($query);
        if (!empty($new_password)) {
            $stmt->bind_param("ssssi", $new_email, $new_phone, $new_address, $hashed_password, $user_id);
        } else {
            $stmt->bind_param("sssi", $new_email, $new_phone, $new_address, $user_id);
        }

        if ($stmt->execute()) {
            $message = "Profile updated successfully!";
            header("Refresh:0"); // Refresh page to show updated details
        } else {
            $message = "Error updating profile.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QUICK BOOKING - Profile</title>
    <?php include 'req/links.php' ?>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
</head>
<style>
    body {
        background-color: #fdf7ec;
    }
    .profile-card {
        max-width: 800px;
        background: white;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        padding: 30px;
        display: flex;
    }
    .profile-image {
        text-align: center;
    }
    .profile-image img {
        width: 150px;
        border-radius: 10px;
    }
    .about-me {
        font-style: italic;
        color: #777;
    }
    .btn-download {
        background-color: #ffb300;
        color: white;
        font-weight: bold;
        border: none;
    }
    .btn-download:hover {
        background-color: #e69a00;
    }
    .hello-badge {
        display: inline-block;
        background-color: #ffb300;
        color: white;
        padding: 5px 15px;
        font-weight: bold;
        border-radius: 5px;
    }
</style>
<body class="bg-light darkmode">
    <?php include 'req/nav.php'; ?>

    <!-- Profile Card Start Here -->
    <div class="container mt-1 p-4 d-flex justify-content-center">
        <div class="profile-card row">
            <!-- Left Section -->
            <div class="col-md-4 text-center">
                <div class="profile-image">
                    <img src="<?= htmlspecialchars($user['picture']) ?>" alt="Profile Picture">
                </div>
                <h5 class="mt-3"><strong>About Me</strong></h5>
                <p class="about-me">Hello, I'm <?= htmlspecialchars($user['name']) ?>. I love exploring new places and experiences.</p>
            </div>

            <!-- Right Section -->
            <div class="col-md-8">
                <span class="hello-badge">HELLO</span>
                <h3 class="mt-2"><strong><?= htmlspecialchars($user['name']) ?></strong></h3>
                <p class="text-muted"><i>Quickbooking</i></p>

                <div class="mt-3">
                    <p><strong>E-mail: </strong><?= htmlspecialchars($user['email']) ?></p>
                    <p><strong>Phone: </strong><?= htmlspecialchars($user['phone']) ?></p>
                    <p><strong>Address: </strong><?= htmlspecialchars($user['address']) ?></p>
                    <p><strong>24/7 Support: </strong><span class="text-success">Available</span></p>
                </div>

                <div class="mt-4">
                    <button class="btn btn-download px-4 mt-2" data-bs-toggle="modal" data-bs-target="#editModal">Edit Profile</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Modal -->
    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                <h5 class="modal-title" id="editModalLabel">Edit Profile</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                <?php if (!empty($message)): ?>
                    <div class="alert alert-info"><?= $message ?></div>
                <?php endif; ?>
                <form method="POST" id="editForm">
                    <div class="mb-3">
                        <label class="form-label">Email:</label>
                        <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Phone:</label>
                        <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($user['phone']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Address:</label>
                        <input type="text" name="address" class="form-control" value="<?= htmlspecialchars($user['address']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">New Password (optional):</label>
                        <input type="password" name="password" class="form-control" placeholder="Enter new password">
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Update</button>
                </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Profile Card End Here -->

    <!-- FOOTER START HERE -->
    
    <?php include 'req/footer.php' ?>

    <!-- FOOTER END HERE -->

<script>
    document.getElementById("editForm").addEventListener("submit", function(event) {
        event.preventDefault();

        let formData = new FormData(this);
        fetch("profile.php", {
            method: "POST",
            body: formData
        })
        .then(response => response.text())
        .then(data => {
            document.querySelector(".modal-body").innerHTML = 
                <div class="alert alert-success" id="successAlert" role="alert">
                    Profile updated successfully! Click to refresh.
                </div>
            ;

            // Click on alert to refresh the page
            document.getElementById("successAlert").addEventListener("click", function() {
                location.reload();
            });
        });
    });
</script>


</body>
</html>
