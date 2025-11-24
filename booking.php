

<?php
// Start session if not already active
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?redirect=booking.php&id=" . $_GET['id'] . "&service=" . $_GET['service'] . "&from=" . $_GET['from'] . "&to=" . $_GET['to'] . "&date=" . $_GET['date']);
    exit();
}

include 'db_connection.php';

// Retrieve URL parameters
$id = $_GET['id'] ?? '';
$name = $_GET['name'] ?? '';
$service = $_GET['service'] ?? '';
$from = $_GET['from'] ?? '';
$to = $_GET['to'] ?? '';
$date = $_GET['date'] ?? '';

// Validate ID to prevent SQL injection
$id = intval($id);

// Fetch booking details
$sql = "";
switch ($service) {
    case "Airplane":
        $sql = "SELECT * FROM airplane_tickets WHERE id = ?";
        break;
    case "Bus":
        $sql = "SELECT * FROM bus_tickets WHERE id = ?";
        break;
    case "Train":
        $sql = "SELECT * FROM train_tickets WHERE id = ?";
        break;
    default:
        echo "<p style='color:red;'>Invalid service type.</p>";
        exit;
}

// Prepare and execute query
$stmt = $con->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

// Ensure a valid result
if ($result->num_rows == 0) {
    echo "<p style='color:red;'>No ticket found for the given ID.</p>";
    exit;
}
$ticket = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>QUICKBOOKING - Booking</title>
    <?php include'req/links.php' ?>
</head>
<style>
    .booking-image {
        text-align: center;
    }
    .booking-image img {
        width: 250px;
        border-radius: 10px;
    }
    .about-web {
        font-style: italic;
        color: #777;
    }
    .btn-download {
        background-color: #ffb300;
        color: white;
        font-weight: bold;
        border: none;
    }
    @media (max-width: 768px) {
        .booking-image img {
            width: 300px;
        }
    }
</style>
<body class="bg-light darkmode">
    <?php include 'req/nav.php'; ?>

    <div class="container mt-4">
        <h2>Booking Details</h2>
        <hr>

        <div class="card mb-4 shadow-sm">
            <div class="row g-0">
                <!-- Left Section -->
                <div class="col-md-4 mt-2 p-2 text-center">
                    <div class="booking-image">
                        <img src="admin/<?= htmlspecialchars($ticket['image_url'] ?? 'default-image.jpg') ?>" class="img-fluid rounded-start" alt="<?= htmlspecialchars($name) ?>">
                    </div>
                    <h5 class="mt-3"><strong>About Me</strong></h5>
                    <p class="about-web">Book tickets, hotels, and tour packages easily with QuickBooking.</p>
                </div>

                <!-- Right Section (Booking Details & Form) -->
                <div class="col-md-8">
                    <div class="card-body">
                        <h3 class="card-title text-center"><?= htmlspecialchars($name) ?></h3>
                        <p class="card-text text-center">
                            <strong>Number:</strong> <?= htmlspecialchars($ticket['flight_number'] ?? $ticket['bus_number'] ?? $ticket['train_number']) ?><br>
                        </p>
                        <div class="row text-center">
                            <div class="row">
                                <div class="col-lg-6 col-6">
                                    <strong>From:</strong> <?= htmlspecialchars($ticket['from_location']) ?><br>
                                </div>
                                <div class="col-lg-6 col-6">
                                    <strong>To:</strong> <?= htmlspecialchars($ticket['to_location']) ?><br>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-6 col-6">
                                    <strong>Date:</strong> <?= htmlspecialchars($ticket['travel_date']) ?><br>
                                </div>
                                <div class="col-lg-6 col-6">
                                    <strong>Time:</strong> <?= htmlspecialchars($ticket['departure_time']) ?><br>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-6 col-6">
                                    <strong>Available:</strong> <?= htmlspecialchars($ticket['available_seats']) ?><br>
                                </div>
                                <div class="col-lg-6 col-6">
                                    <strong>Price:</strong> ₹<?= htmlspecialchars($ticket['price']) ?>
                                </div>
                            </div>
                        </div>

                        <!-- Booking Form -->
                        <h2 class="mt-4 text-center">Add Passenger Details</h2>
                        <form action="confirm_booking.php" method="POST">
                            <input type="hidden" name="id" value="<?= htmlspecialchars($ticket['id']) ?>">
                            <input type="hidden" name="t_companyname" value="<?= htmlspecialchars($name) ?>">
                            <input type="hidden" name="service" value="<?= htmlspecialchars($service) ?>">
                            <input type="hidden" name="from" value="<?= htmlspecialchars($from) ?>">
                            <input type="hidden" name="to" value="<?= htmlspecialchars($to) ?>">
                            <input type="hidden" name="date" value="<?= htmlspecialchars($date) ?>">
                            <input type="hidden" name="price" value="<?= htmlspecialchars($ticket['price']) ?>">
                            <input type="hidden" name="departure_time" value="<?= htmlspecialchars($ticket['departure_time']) ?>">


                            <div id="passenger-fields">
                                <div class="mb-3 passenger-group">
                                    <label class="form-label">Passenger Name:</label>
                                    <input type="text" name="passenger_name[]" class="form-control" required>
                                </div>
                            </div>

                            <button type="button" class="btn btn-secondary mb-3" onclick="addPassenger()">+ Add Another Passenger</button>

                            <div class="mb-3">
                                <label for="email" class="form-label">Email:</label>
                                <input type="email" id="email" name="email" class="form-control" value="<?= htmlspecialchars($_SESSION['user_email']) ?>" readonly>
                            </div>

                            <div class="mb-3">
                                <label for="phone" class="form-label">Phone:</label>
                                <input type="tel" id="phone" name="phone" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label>Payment Method:</label>
                                <select name="payment_method" class="form-select" required>
                                    <option value="">Select Payment Method</option>
                                    <option value="UPI">UPI</option>
                                    <option value="Credit Card">Credit Card</option>
                                    <option value="Debit Card">Debit Card</option>
                                </select>
                            </div>

                            <button type="submit" class="btn btn-success">Confirm Booking</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    function addPassenger() {
        const container = document.getElementById('passenger-fields');
        const div = document.createElement('div');
        div.classList.add('mb-3', 'passenger-group');
        div.innerHTML = `
            <label class="form-label">Passenger Name:</label>
            <input type="text" name="passenger_name[]" class="form-control" required>
            <button type="button" class="btn btn-danger btn-sm mt-2" onclick="removePassenger(this)">Remove</button>
        `;
        container.appendChild(div);
    }

    function removePassenger(button) {
        button.parentElement.remove();
    }
    </script>


    <!-- Include Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
