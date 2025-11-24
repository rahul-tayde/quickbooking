
<?php
require('db_connection.php'); // Database connection

// Check if ID is set in the URL
if (isset($_GET['id'])) {
    $room_id = $_GET['id'];

    // Fetch room details from the database
    $sql = "SELECT * FROM rooms WHERE id = ?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("i", $room_id);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if the room exists
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
    } else {
        echo "<h3>Room not found!</h3>";
        exit();
    }
} else {
    echo "<h3>Invalid request!</h3>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $row['room_name']; ?> - Details</title>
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

    <h2 class="mt-5 text-center"><?php echo $row['room_name']; ?></h2>
    <!-- profile -->
    <div class="container mt-1 p-4 d-flex justify-content-center">
        <div class="profile-card row">
            <!-- Left Section -->
            <div class="col-md-4 text-center">
                <div class="profile-image">
                    <img src="admin/uploads/rooms/<?php echo $row['image']; ?>" alt="Profile Picture">
                </div>
                <h5 class="mt-3"><strong>About Me</strong></h5>
                <p class="about-me">Hi there! I'm <?php echo $row['room_name']; ?>. A perfect blend of comfort and style awaits you here.</p>
            </div>

            <!-- Right Section -->
            <div class="col-md-8">
                <span class="hello-badge">Rooms</span>
                <h3 class="mt-2"><strong><?php echo $row['room_name']; ?></strong></h3>
                <p class="text-muted"><i>Quickbooking</i></p>

                <div class="mt-3">
                    <h5 class="mb-3"><?= $row['room_name']; ?></h5>

                    <div class="features mb-3">
                        <h6 class="mb-1">Features</h6>
                        <span class="badge rounded-pill bg-light text-dark text-wrap"><?= $row['rooms_count']; ?> Room</span>
                        <span class="badge rounded-pill bg-light text-dark text-wrap"><?= $row['bathroom_count']; ?> Bathroom</span>
                        <span class="badge rounded-pill bg-light text-dark text-wrap"><?= $row['balcony_count']; ?> Balcony</span>
                        <span class="badge rounded-pill bg-light text-dark text-wrap"><?= $row['sofa_count']; ?> Sofa</span>
                    </div>

                    <div class="facilities mb-3">
                        <h6 class="mb-1">Facilities</h6>
                        <?php 
                        $facilities = explode(',', $row['facilities']); // Assuming facilities are stored as comma-separated values
                        foreach ($facilities as $facility) : ?>
                        <span class="badge rounded-pill bg-light text-dark text-wrap"><?= trim($facility); ?></span>
                        <?php endforeach; ?>
                    </div>

                    <div class="guests mb-3">
                        <h6 class="mb-1">Guests</h6>
                        <span class="badge rounded-pill bg-light text-dark text-wrap"><?= $row['adults']; ?> Adults</span>
                        <span class="badge rounded-pill bg-light text-dark text-wrap"><?= $row['children']; ?> Children</span>
                    </div>

                    <div class="Rating">
                        <h6 class="mb-1">Rating</h6>
                        <span class="badge rounded-pill bg-warning text-dark text-wrap">⭐ <?= $row['rating']; ?>/5</span>
                    </div>
                </div>

                <div class="mt-4">
                    <button class="btn btn-download px-4 mt-2" data-bs-toggle="modal" data-bs-target="#editModal">Edit Profile</button>
                </div>
            </div>
        </div>
    </div>
    <!-- profile -->

    <h2><?php echo $row['room_name']; ?></h2>
    <img src="images/Hotel-img/rooms/<?php echo $row['image']; ?>" alt="Room Image" width="400">
    
    <h3>Features:</h3>
    <ul>
        <li>Rooms: <?php echo $row['rooms_count']; ?></li>
        <li>Bathrooms: <?php echo $row['bathroom_count']; ?></li>
        <li>Balconies: <?php echo $row['balcony_count']; ?></li>
        <li>Sofas: <?php echo $row['sofa_count']; ?></li>
    </ul>

    <h3>Facilities:</h3>
    <p><?php echo $row['facilities']; ?></p>

    <h3>Guests:</h3>
    <p>Adults: <?php echo $row['adults']; ?> | Children: <?php echo $row['children']; ?></p>

    <h3>Price Per Night:</h3>
    <p>₹<?php echo $row['price_per_night']; ?></p>

    <h3>Rating:</h3>
    <div class="Rating">
        <span class="badge rounded-pill bg-warning text-dark text-wrap">⭐ <?= $row['rating']; ?>/5</span>
    </div>
    <a href="booking.php?id=<?php echo $row['id']; ?>" class="btn btn-primary">Book Now</a>




    <!-- Include Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
