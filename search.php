<?php include 'db_connection.php' ?>
<?php

// Get values from SEO-friendly URL
$from = mysqli_real_escape_string($con, $_GET['from'] ?? '');
$to = mysqli_real_escape_string($con, $_GET['to'] ?? '');
$service_type = mysqli_real_escape_string($con, $_GET['serviceType'] ?? '');
$date = mysqli_real_escape_string($con, $_GET['date'] ?? '');
$passengerCount = (int) ($_GET['passengerCount'] ?? 1); // Default 1 if not provided

// Validate inputs
if (empty($from) || empty($to) || empty($service_type) || empty($date) || $passengerCount < 1) {
    echo "<p>Invalid search request. Please enter valid details.</p>";
    exit;
}

// Prepare SQL query
$sql = "";
switch ($service_type) {
    case "Airplane":
        $sql = "SELECT id, airplane_name AS name, flight_number AS number, from_location, to_location, travel_date, available_seats, price, image_url, departure_time 
                FROM airplane_tickets 
                WHERE from_location = ? AND to_location = ? AND travel_date = ? AND available_seats >= ?";
        break;
    
    case "Bus":
        $sql = "SELECT id, bus_name AS name, bus_number AS number, from_location, to_location, travel_date, available_seats, price, image_url, departure_time
                FROM bus_tickets 
                WHERE from_location = ? AND to_location = ? AND travel_date = ? AND available_seats >= ?";
        break;

    case "Train":
        $sql = "SELECT id, train_name AS name, train_number AS number, from_location, to_location, travel_date, available_seats, price, image_url, departure_time
                FROM train_tickets 
                WHERE from_location = ? AND to_location = ? AND travel_date = ? AND available_seats >= ?";
        break;

    default:
        echo "<p>Invalid service type selected.</p>";
        exit;
}

// Prepare and execute the query
$stmt = $con->prepare($sql);
$stmt->bind_param("sssi", $from, $to, $date, $passengerCount);
$stmt->execute();
$result = $stmt->get_result();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QUICK BOOKING - Search </title>
    <?php include 'req/links.php' ?>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
</head>
<style>
    .profile-image {
    text-align: center;
    height: 100%; /* Ensure it takes full height */
    display: flex;
    align-items: center;
    justify-content: center;
}

.profile-image img {
    width: 100%; /* Ensures responsiveness */
    max-width: 100%; /* Makes it fit the column */
    height: 100%; /* Full height to match its container */
    max-height: 150px; /* Prevents excessive stretching */
    object-fit: cover; /* Crops the image properly */
    border-radius: 10px;
}

/* Ensure responsiveness for mobile screens */
@media (max-width: 768px) {
    .profile-image img {
        max-width: 100%;
        max-height: 240px; /* Adjust height for better fitting */
    }
}

</style>
<body class="bg-light darkmode">
    <?php include 'req/nav.php'; ?>
    
    <!-- HTML Structure to Display Results -->
    <div class="container mt-4">
        <h3 class="mb-4">
            <strong>SEARCH : </strong>
            <b style="color: #007bff;"><?= htmlspecialchars($from) ?></b> 
            <i class="bi bi-arrow-right-square-fill" style="color: #28a745;"></i> 
            <b style="color: #007bff;"><?= htmlspecialchars($to) ?></b> 
            | <?= htmlspecialchars($service_type) ?> Tickets 
        </h3>

        <div class="row">
            <?php
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $image = !empty($row['image_url']) ? 'admin/' . htmlspecialchars($row['image_url']) : 'admin/uploads/default-image.jpg';
            ?>
                    <div class="col-md-6 mb-4">
                        <div class="card" style="max-width: 540px;">
                            <div class="row g-0">
                                <div class="col-md-4">
                                    <div class="profile-image p-2">
                                        <img src="<?= htmlspecialchars($image) ?>" alt="<?= htmlspecialchars($row['name']) ?>" style="object-fit: cover;">
                                    </div>
                                </div>
                                
                                <div class="col-md-8">
                                    <div class="card-body">
                                        <h5 class="card-title text-center fw-bold"><?= htmlspecialchars($row['name']) ?></h5>
                                        <p class="card-title text-center"><strong>Number:</strong> <?= htmlspecialchars($row['number']) ?></p>
                                        <div class="row">
                                            <div class="col-lg-6 col-6">
                                                <strong>From:</strong> <?= htmlspecialchars($row['from_location']) ?><br>
                                            </div>
                                            <div class="col-lg-6 col-6">
                                                <strong>To:</strong> <?= htmlspecialchars($row['to_location']) ?><br>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-lg-6 col-6">
                                                <strong>Date:</strong> <?= htmlspecialchars($row['travel_date']) ?><br>
                                            </div>
                                            <div class="col-lg-6 col-6">
                                                <strong>Time:</strong> <?= htmlspecialchars($row['departure_time']) ?><br>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-lg-6 col-6">
                                                <strong>Available:</strong> <?= htmlspecialchars($row['available_seats']) ?><br>
                                            </div>
                                            <div class="col-lg-6 col-6">
                                                <strong>Price:</strong> ₹<?= htmlspecialchars($row['price']) ?>
                                            </div>
                                        </div>
                                        <div class="row mt-3 d-flex justify-content-center">
                                            <div class="col-auto">
                                                <a href="booking.php?id=<?= urlencode($row['id']) ?>&name=<?= urlencode($row['name']) ?>&service=<?= urlencode($service_type) ?>&from=<?= urlencode($from) ?>&to=<?= urlencode($to) ?>&date=<?= urlencode($date) ?>" 
                                                class="btn btn-primary">Book Now</a>
                                            </div>
                                        </div>


                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
            <?php
                }
            } else {
                echo "<p>No tickets available for the selected route and date.</p>";
            }
            $stmt->close();
            $con->close();
            ?>
        </div>
    </div>



    <!-- Include Bootstrap JS, Swiper JS, and Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    
</body>
</html>
