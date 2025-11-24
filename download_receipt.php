<?php

ini_set('display_errors', 0);
error_reporting(0);

require_once 'dompdf/autoload.inc.php';
use Dompdf\Dompdf;
require_once 'db_connection.php'; // your DB connection

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid booking ID.");
}

$id = (int)$_GET['id'];

// Fetch booking
$stmt = $con->prepare("SELECT * FROM bookings WHERE booking_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$booking = $result->fetch_assoc();
$stmt->close();

if (!$booking) {
    die("Booking not found.");
}

// Fetch passengers
$passenger_stmt = $con->prepare("SELECT name FROM passengers WHERE booking_id = ?");
$passenger_stmt->bind_param("i", $id);
$passenger_stmt->execute();
$passenger_result = $passenger_stmt->get_result();

$passenger_names = [];
while ($row = $passenger_result->fetch_assoc()) {
    $passenger_names[] = htmlspecialchars($row['name']);
}
$passenger_stmt->close();

$passenger_list_html = implode('<br>', $passenger_names);

// HTML content
$html = '
<div style="font-family: Arial, sans-serif; max-width: 750px; margin: 0 auto; border-radius: 15px; overflow: hidden; box-shadow: 0 0 10px rgba(0,0,0,0.15); border: 1px solid #ddd;">

    <div style="background-color: #4e54c8; color: white; padding: 20px;">
        <h1 style="margin: 0; font-size: 28px; text-align: center;">QuickBooking Travel Confirmation</h1>
        <p style="text-align: center; font-size: 14px; margin-top: 5px;">Your verified itinerary and booking details</p>
    </div>

    <div style="padding: 25px; background-color: #f9f9f9;">
        <h1 style="display: inline-block; background-color: #fffbe6; color: #4e54c8; font-size: 20px; padding: 8px 16px; border-radius: 10px; margin-top: 5px; text-align: center;">
            Enjoy your journey with ' . htmlspecialchars($booking['t_companyname']) . ' – Your travel partner!
        </h1>
        <table width="100%" cellpadding="10" cellspacing="0" style="font-size: 15px; color: #333;">
            <tr>
                <td><strong style="color:#4e54c8;">Booking ID:</strong></td>
                <td>' . htmlspecialchars($booking['booking_id']) . '</td>
            </tr>
            <tr>
                <td><strong style="color:#4e54c8;">Service:</strong></td>
                <td>' . htmlspecialchars($booking['service']) . '</td>
            </tr>s
            <tr>
                <td><strong style="color:#4e54c8;">Passenger Name:</strong></td>
                <td>' . $passenger_list_html . '</td>
            </tr>
            <tr>
                <td><strong style="color:#4e54c8;">From:</strong></td>
                <td>' . htmlspecialchars($booking['from_location']) . '</td>
            </tr>
            <tr>
                <td><strong style="color:#4e54c8;">To:</strong></td>
                <td>' . htmlspecialchars($booking['to_location']) . '</td>
            </tr>
            <tr>
                <td><strong style="color:#4e54c8;">Travel Date:</strong></td>
                <td>' . htmlspecialchars($booking['travel_date']) . '</td>
            </tr>
            <tr>
                <td><strong style="color:#4e54c8;">Departure Time:</strong></td>
                <td>' . htmlspecialchars($booking['departure_time']) . '</td>
            </tr>
            <tr>
                <td><strong style="color:#4e54c8;">Email:</strong></td>
                <td>' . htmlspecialchars($booking['email']) . '</td>
            </tr>
            <tr>
                <td><strong style="color:#4e54c8;">Phone:</strong></td>
                <td>' . htmlspecialchars($booking['phone']) . '</td>
            </tr>
            <tr>
                <td><strong style="color:#4e54c8;">Payment Method:</strong></td>
                <td>' . htmlspecialchars($booking['payment_method']) . '</td>
            </tr>
            <tr>
                <td><strong style="color:#4e54c8;">Reservation Price:</strong></td>
                <td>' . htmlspecialchars($booking['price']) . '</td>
            </tr>
            <tr>
                <td><strong style="color:#4e54c8;">Booked At:</strong></td>
                <td>' . htmlspecialchars($booking['booked_at']) . '</td>
            </tr>
        </table>
    </div>

    <div style="padding: 20px; background-color: #fffbe6; border-top: 1px solid #ddd; font-size: 14px; color: #555;">
        <strong style="color: #d35400;">Important Notes:</strong>
        <ul style="padding-left: 20px; margin-top: 10px;">
            <li>Please arrive at least <strong>1 hour before departure</strong>.</li>
            <li>Carry a valid government-issued ID for verification.</li>
            <li>Keep your phone and email accessible for travel updates.</li>
            <li>Contact QuickBooking support for help: <a href="#">support@quickbooking.com</a></li>
        </ul>
    </div>

    <div style="background-color: #4e54c8; color: white; text-align: center; padding: 15px; font-size: 13px;">
        Thank you for choosing QuickBooking. Have a safe and pleasant journey!
    </div>

</div>

';

// Generate and stream the PDF
$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

header("Content-Type: application/pdf");
header("Content-Disposition: attachment; filename=receipt_{$id}.pdf");
$dompdf->stream("QuickBooking_Confirmation_" . $booking['booking_id'] . ".pdf", array("Attachment" => 1));
?>