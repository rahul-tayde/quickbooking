<?php include 'req/db_connection.php' ?>
<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $service_type = $con->real_escape_string($_POST['service_type']);
    $company_name = $con->real_escape_string($_POST['company_name']);
    $service_number = $con->real_escape_string($_POST['service_number']);
    $from_location = $con->real_escape_string($_POST['from_location']);
    $to_location = $con->real_escape_string($_POST['to_location']);
    $travel_date = $con->real_escape_string($_POST['travel_date']);
    $available_seats = (int) $_POST['available_seats'];
    $price = (float) $_POST['price'];
    $departure_time = isset($_POST['departure_time']) ? $con->real_escape_string($_POST['departure_time']) : null;
    

    // Handle Image Upload
    $upload_dir = "uploads/$service_type/"; // Inside admin folder
    $full_upload_dir = __DIR__ . '/' . $upload_dir; // Absolute path

    if (!is_dir($full_upload_dir)) {
        mkdir($full_upload_dir, 0777, true);
    }

    $image_name = basename($_FILES['image']['name']);
    $image_path = $upload_dir . $image_name; // Relative to admin
    $full_image_path = $full_upload_dir . $image_name; // Absolute path

    if (move_uploaded_file($_FILES['image']['tmp_name'], $full_image_path)) {
        
        // Define table and column names based on service type
        $table = '';
        $name_col = '';
        $number_col = '';

        switch ($service_type) {
            case "airplane":
                $table = "airplane_tickets";
                $name_col = "airplane_name";
                $number_col = "flight_number";
                break;

            case "bus":
                $table = "bus_tickets";
                $name_col = "bus_name";
                $number_col = "bus_number";
                break;

            case "train":
                $table = "train_tickets";
                $name_col = "train_name";
                $number_col = "train_number";
                break;

            default:
                echo "<div class='alert alert-danger'>Invalid Service Type</div>";
                exit;
        }

        // Insert into the respective table
        $sql = "INSERT INTO $table 
                ($name_col, $number_col, from_location, to_location, travel_date, departure_time, available_seats, price, image_url) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $con->prepare($sql);
        $stmt->bind_param("ssssssids", $company_name, $service_number, $from_location, $to_location, $travel_date, $departure_time, $available_seats, $price, $image_path);

        if ($stmt->execute()) {
            echo "<div class='alert alert-success text-center'>Ticket inserted successfully into $table!</div>";
        } else {
            echo "<div class='alert alert-danger'>Error inserting ticket: " . $stmt->error . "</div>";
        }

        $stmt->close();
    } else {
        echo "<div class='alert alert-warning'>Failed to upload image.</div>";
    }

    $con->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Insert Multiple Tickets</title>
    <?php require('req/links.php'); ?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <?php include 'req/header.php' ?>
    <div class="col-lg-10 ms-auto p-4 overflow-hidden mt-lg-0 mt-5">
    <h2 class="text-center mb-4">Add Ticket (Bus, Train, or Airplane)</h2>
    <div class="bg-white p-4 shadow rounded">
        <form action="insert_multiple_tickets.php" method="POST" enctype="multipart/form-data">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Service Type</label>
                    <select name="service_type" class="form-select" required>
                        <option value="airplane">Airplane</option>
                        <option value="bus">Bus</option>
                        <option value="train">Train</option>
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Company Name</label>
                    <input type="text" name="company_name" class="form-control" placeholder="Airplane/Bus/Train Name" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Service Number</label>
                    <input type="text" name="service_number" class="form-control" placeholder="Flight/Bus/Train Number" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">From Location</label>
                    <input type="text" name="from_location" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">To Location</label>
                    <input type="text" name="to_location" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Travel Date</label>
                    <input type="date" name="travel_date" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Available Seats</label>
                    <input type="number" name="available_seats" class="form-control" min="1" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Price (INR)</label>
                    <input type="number" name="price" class="form-control" min="0" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Upload Image</label>
                    <input type="file" name="image" class="form-control" accept="image/*" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Departure Time</label>
                    <input type="time" name="departure_time" class="form-control" required>
                </div>

                <div class="col-12 text-center mt-3">
                    <button type="submit" class="btn btn-primary">Insert Ticket</button>
                </div>
            </div> 
        </form>
    </div>
    </div>


    <?php require('req/scripts.php'); ?>
</body>
</html>
