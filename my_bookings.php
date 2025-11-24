
<?php
session_start();
require 'db_connection.php';

$user_email = $_SESSION['user_email'] ?? '';

if (!$user_email) {
    // Redirect to login if email is not set in session
    header("Location: login.php");
    exit;
}

$stmt = $con->prepare("SELECT * FROM bookings WHERE email = ? ORDER BY booked_at DESC");
$stmt->bind_param("s", $user_email);
$stmt->execute();
$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>QUICKBOOKING -My Bookings</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include 'req/links.php' ?>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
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

    .hello-badge {
        display: inline-block;
        background-color: #ffb300;
        color: white;
        padding: 5px 15px;
        font-weight: bold;
        border-radius: 5px;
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
    <h2 class="text-center">All Bookings</h2>
    <hr>
    <?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success"><?= $_SESSION['success'] ?></div>
    <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <div class="row">
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="col-md-6 mb-4 p-2">
                <div class="card" style="max-width: 600px;">
                    <div class="row g-0">                                
                        <div class="col-md-12">
                            <div class="card-body">
                                <div class="d-flex justify-content-center">
                                    <h5 class="card-title hello-badge fw-bold"><?= htmlspecialchars($row['service']) ?></h5>
                                </div>

                                <div class="d-flex justify-content-center">
                                <p class="badge rounded-pill bg-light text-dark fs-5">Travel with <?= htmlspecialchars($row['t_companyname']) ?></p>
                                </div>
                                
                                <div class="row">
                                    <div class="col-lg-5 col-12">
                                        <strong>From:</strong> <?= htmlspecialchars($row['from_location']) ?><br>
                                    </div>
                                    <div class="col-lg-7 col-12">
                                        <strong>To:</strong> <?= htmlspecialchars($row['to_location']) ?><br>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-5 col-12">
                                        <strong>Time:</strong> <?= htmlspecialchars($row['departure_time']) ?><br>
                                    </div>
                                    <div class="col-lg-7 col-12">
                                        <strong>Price:</strong> ₹<?= htmlspecialchars($row['price']) ?><br>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-5 col-12">
                                        <strong>Date:</strong> <?= htmlspecialchars($row['travel_date']) ?><br>
                                    </div>
                                    <div class="col-lg-7 col-12">
                                        <strong>Phone:</strong> <?= htmlspecialchars($row['phone']) ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-5 col-12">
                                        <strong>Payment:</strong> <?= htmlspecialchars($row['payment_method']) ?><br>
                                    </div>
                                    <div class="col-lg-7 col-12">
                                        <strong>Email:</strong> <?= htmlspecialchars($row['email']) ?><br>
                                    </div>
                                </div>
                            </div>

                            <h5 class="mt-3 text-center"><strong>Passengers</strong></h5>
                            <ul>
                                <?php
                                $booking_id = $row['booking_id'];
                                $passenger_result = $con->query("SELECT name FROM passengers WHERE booking_id = $booking_id");
                                while ($p = $passenger_result->fetch_assoc()) { ?>
                                    <span class="badge rounded-pill bg-light text-dark text-center text-wrap" style="font-size: 15px;"><?= htmlspecialchars($p['name']); ?></span>
                                    
                                <?php }
                                ?>
                            </ul>

                            <div class="d-flex justify-content-center align-items-center gap-2 mt-2 mb-3">

                                <form action="cancel_booking.php" method="POST" onsubmit="return confirm('Are you sure you want to cancel this booking?');" class="m-0">
                                    <input type="hidden" name="booking_id" value="<?= htmlspecialchars($row['booking_id']) ?>">
                                    <input type="hidden" name="email" value="<?= htmlspecialchars($_SESSION['user_email']) ?>">
                                    <button type="submit" class="btn btn-danger btn-sm">Cancel Booking</button>
                                </form>

                                <a href="download_receipt.php?id=<?= $row['booking_id'] ?>" class="btn btn-sm btn-primary">Download PDF</a>

                            </div>
                        </div>
                    </div>
                </div>
            </div>  
        <?php endwhile; ?>
    </div>
</div>
            



<!-- Include Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
