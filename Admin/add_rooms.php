
<?php
    if (isset($_POST['submit'])) {
        include 'req/db_connection.php'; // Include database connection
    
        if ($con->connect_error) {
            die("Connection failed: " . $con->connect_error);
        }
    
        $room_name = $_POST['room_name'];
        $rooms_count = $_POST['rooms_count'];
        $bathroom_count = $_POST['bathroom_count'];
        $balcony_count = $_POST['balcony_count'];
        $sofa_count = $_POST['sofa_count'];
        $facilities = $_POST['facilities'];
        $adults = $_POST['adults'];
        $children = $_POST['children'];
        $price_per_night = $_POST['price_per_night'];
        $rating = $_POST['rating']; // New rating field
    
        $image = $_FILES['image']['name'];
        $target = "uploads/rooms/" . basename($image);
        move_uploaded_file($_FILES['image']['tmp_name'], $target);
    
        // Include rating in the SQL query
        $sql = "INSERT INTO rooms (room_name, image, rooms_count, bathroom_count, balcony_count, sofa_count, facilities, adults, children, price_per_night, rating) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $con->prepare($sql);
        $stmt->bind_param("ssiiiiissdi", $room_name, $image, $rooms_count, $bathroom_count, $balcony_count, $sofa_count, $facilities, $adults, $children, $price_per_night, $rating);
    
        if ($stmt->execute()) {
            echo "<div class='alert alert-success mt-3'>Room added successfully with rating!</div>";
        } else {
            echo "<div class='alert alert-danger mt-3'>Error: " . $stmt->error . "</div>";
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
    <title>Insert Room</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-4">
        <h2>Insert Room Data</h2>
        <form action="" method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">Room Name</label>
                <input type="text" name="room_name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Image</label>
                <input type="file" name="image" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Rooms Count</label>
                <input type="number" name="rooms_count" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Bathroom Count</label>
                <input type="number" name="bathroom_count" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Balcony Count</label>
                <input type="number" name="balcony_count" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Sofa Count</label>
                <input type="number" name="sofa_count" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Facilities</label>
                <textarea name="facilities" class="form-control" required></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Adults</label>
                <input type="number" name="adults" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Children</label>
                <input type="number" name="children" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Price Per Night</label>
                <input type="number" name="price_per_night" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Rating (1-5)</label>
                <input type="number" name="rating" class="form-control" min="1" max="5" step="0.1" required>
            </div>
            <button type="submit" name="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>

</body>
</html>
