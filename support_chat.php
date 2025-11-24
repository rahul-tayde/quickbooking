<?php
// Define chatbot responses based on keywords
$rules = [
    "book ticket" => "You can book a ticket by visiting our website, selecting your destination, choosing the date, and making the payment.",
    "book hotel" => "To book a hotel, go to the 'Hotels' section, enter your destination, check-in/check-out dates, and confirm your booking.",
    "bus booking" => "We offer bus ticket bookings! Visit our website, enter your destination, and book a bus ticket easily.",
    "airplane booking" => "For flight bookings, go to our 'Flights' section, choose your route, select a flight, and proceed with payment.",
    "special packages" => "We offer special travel packages! Check out our website for exclusive deals on hotels, flights, and more.",
    "cancel booking" => "To cancel your booking, log in to your account, go to 'My Bookings,' select the booking, and click 'Cancel'.",
    "refund process" => "Refunds are processed within 5-7 working days after cancellation. Contact customer support for any issues.",
    "contact support" => "You can reach our support team via email at support@quickbooking.com or call us at +1234567890."
];

// Get user-selected keyword
$user_message = strtolower(trim($_POST['message'] ?? ''));

// Default response if no keyword is found
$bot_reply = "Sorry, I couldn't understand. Please contact customer support for further assistance.";

// Check if the clicked badge matches any rule
if (array_key_exists($user_message, $rules)) {
    $bot_reply = $rules[$user_message];
}

// Return response
echo $bot_reply;
?>
