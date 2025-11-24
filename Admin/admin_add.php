<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    include 'req/db_connection.php'; // Include database connection

    $admin_name = $_POST['admin_name'];
    $admin_pass = $_POST['admin_pass']; // ✅ Store the password as plain text

    $sql = "INSERT INTO admin_cred (admin_name, admin_pass) VALUES (?, ?)";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("ss", $admin_name, $admin_pass);

    if ($stmt->execute()) {
        echo "<script>alert('Admin added successfully!'); window.location.href='admin_add.php';</script>";
    } else {
        echo "<script>alert('Error adding admin'); window.location.href='admin_add.php';</script>";
    }

    $stmt->close();
    $con->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Add Admin</title>
    <?php require('req/links.php'); ?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <?php include 'req/header.php' ?>
    <!-- Main Content -->
    <div class="col-lg-10 ms-auto p-4 overflow-hidden mt-lg-0 mt-5">
    <h2 class="text-center mb-4">Add New Admin</h2>
    <div class="bg-white p-4 shadow rounded">
        <form action="admin_add.php" method="POST">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Admin Name</label>
                    <input type="text" name="admin_name" class="form-control" placeholder="Enter Admin Name" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Admin Password</label>
                    <input type="password" name="admin_pass" class="form-control" placeholder="Enter Password" required>
                </div>

                <div class="col-12 text-center mt-3">
                    <button type="submit" class="btn btn-primary">Add Admin</button>
                </div>
            </div> 
        </form>
    </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
