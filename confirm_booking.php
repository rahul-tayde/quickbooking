<?php
session_start();
require 'db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $t_companyname = $_POST['t_companyname'] ?? '';
    $passenger_names = $_POST['passenger_name'] ?? [];
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $service = $_POST['service'] ?? '';
    $from = $_POST['from'] ?? '';
    $to = $_POST['to'] ?? '';
    $date = $_POST['date'] ?? '';
    $payment = $_POST['payment_method'] ?? '';
    $price = $_POST['price'] ?? '';
    $departure_time = $_POST['departure_time'] ?? '';

    // Validate required fields
    if (empty($service) || empty($from) || empty($to) || empty($date) || empty($email) || empty($phone) || empty($payment) || empty($price) || empty($departure_time)) {
        $_SESSION['error'] = "All fields are required.";
        header("Location: booking.php");
        exit;
    }

    // Ensure a valid service type
    $valid_services = ["Airplane", "Bus", "Train"];
    if (!in_array($service, $valid_services)) {
        $_SESSION['error'] = "Invalid service type.";
        header("Location: booking.php");
        exit;
    }

    // Calculate total price
    $valid_passengers = array_filter($passenger_names, fn($p) => !empty(trim($p)));
    $num_passengers = count($valid_passengers);
    $total_price = $price * $num_passengers;

    // // Insert booking into database
    // $stmt = $con->prepare("INSERT INTO bookings (service, from_location, to_location, travel_date, email, phone, payment_method, departure_time, price) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");

    // if (!$stmt) {
    //     die("Prepare failed: " . $con->error);
    // }

    // $stmt->bind_param("sssssssss", $service, $from, $to, $date, $email, $phone, $payment, $departure_time, $total_price);
    // $stmt->execute();
    // $booking_id = $stmt->insert_id;

    // Insert booking into database
    $stmt = $con->prepare("INSERT INTO bookings (t_companyname, service, from_location, to_location, travel_date, email, phone, payment_method, departure_time, price) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    if (!$stmt) {
        die("Prepare failed: " . $con->error);
    }

    $stmt->bind_param("ssssssssss", $t_companyname, $service, $from, $to, $date, $email, $phone, $payment, $departure_time, $total_price);
    $stmt->execute();
    $booking_id = $stmt->insert_id;

    // Insert each passenger
    if (!empty($valid_passengers)) {
        $stmt_p = $con->prepare("INSERT INTO passengers (booking_id, name) VALUES (?, ?)");
        foreach ($valid_passengers as $pname) {
            $stmt_p->bind_param("is", $booking_id, $pname);
            $stmt_p->execute();
        }
    }

    // Redirect with success message
    $_SESSION['success'] = "Booking Successful!";
    header("Location: my_bookings.php");
    exit;
}
?>
