<?php require('db_connection.php'); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuickBooking - Airplane</title>
    <?php include'req/links.php' ?>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
</head>
<style>
    .availability-form{
        margin-top: -45px;
        z-index: 2;
        position: relative;
    }

    .a_card:hover {
            transform: translateY(-7px);
            transition: all 0.1s ease-in-out;
            box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.2);
        }

    .suggestions {
        position: absolute;
        background: white;
        border: 1px solid #ddd;
        max-height: 150px;
        overflow-y: auto;
        width: 90%;
        z-index: 1000;
    }
    .suggestions div {
        padding: 8px;
        cursor: pointer;
    }
    .suggestions div:hover {
        background: #f0f0f0;
    }

    .airplane-image {
        text-align: center;
        height: 100%; /* Ensure it takes full height */
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .airplane-image img {
        width: 100%; /* Ensures responsiveness */
        max-width: 100%; /* Makes it fit the column */
        height: 100%; /* Full height to match its container */
        max-height: 200px; /* Prevents excessive stretching */
        object-fit: cover; /* Crops the image properly */
        border-radius: 10px;
    }

    .custom-margin {
        margin-left: 12.333333%; 
    }

    /* Ensure responsiveness for mobile screens */
    @media (max-width: 768px) {
        .airplane-image img {
            max-width: 100%;
            max-height: 240px; /* Adjust height for better fitting */
        }
    }

    @media screen and (max-width: 575px) {
        .availability-form{
            margin: 0px;
            padding: 35px !important;
            
        }

        .custom-margin {
            margin-left: 2.333333%; 
        }
    }

</style>
<body class="bg-light">
    <?php include'req/nav.php' ?>
    
    <!-- Carousel / Image Slider Start -->
    <div class="container-fluid p-0">
                <!-- Swiper -->
        <div class="swiper swiper-container">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <img src="images/slider-img/airplane/1.gif" class="w-100 d-block"/>
                </div>
                <div class="swiper-slide">
                    <img src="images/slider-img/airplane/2.gif" class="w-100 d-block"/>
                </div>
                <div class="swiper-slide">
                    <img src="images/slider-img/airplane/3.gif" class="w-100 d-block" />
                </div>
                <div class="swiper-slide">
                    <img src="images/slider-img/airplane/4.gif" class="w-100 d-block" />
                </div>
            </div>
            
        </div>
    </div>

    <!-- Carousel / Image Slider END -->

    <!-- CHECK AVAILABILITY START -->

    <div class="container availability-form">
        <div class="row">
            <div class="col-lg-12 bg-white shadow p-4 rounded">
                <h5 class="mb-4">Check Booking Availability</h5>
                <form id="searchForm" method="GET" action="search.php">
                    <div class="row align-items-end">

                        <!-- From -->
                        <div class="col-lg-2 mb-3 position-relative">
                            <label class="form-label" style="font-weight: 500;">From</label>
                            <input type="text" name="from" id="fromCity" class="form-control shadow-none" placeholder="Select Origin" required>
                            <div id="fromSuggestions" class="suggestions"></div>
                        </div>

                        <!-- To -->
                        <div class="col-lg-2 mb-3 position-relative">
                            <label class="form-label" style="font-weight: 500;">To</label>
                            <input type="text" name="to" id="toCity" class="form-control shadow-none" placeholder="Select Destination" required>
                            <div id="toSuggestions" class="suggestions"></div>
                        </div>

                        <!-- Date -->
                        <div class="col-lg-3 mb-3">
                            <label class="form-label" style="font-weight: 500;">Date</label>
                            <input type="date" name="date" id="travelDate" class="form-control shadow-none" required>
                        </div>

                        <!-- Service Type -->
                        <div class="col-lg-2 mb-3">
                            <label class="form-label" style="font-weight: 500;">Service</label>
                            <select name="serviceType" id="serviceType" class="form-select shadow-none" required>
                                <option value="Airplane">Airplane</option>
                            </select>
                        </div>

                        <!-- Number of Passengers -->
                        <div class="col-lg-2 mb-3">
                            <label class="form-label" style="font-weight: 500;">Adults & Children</label>
                            <input type="number" name="passengerCount" id="passengerCount" class="form-control shadow-none" placeholder="Enter number" min="1" max="50" required>
                        </div>

                        <!-- Search Button -->
                        <div class="col-lg-1 mb-lg-3 mt-2">
                            <button type="submit" class="btn btn-primary text-white shadow-none">Search</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <!-- airplane sugeestions section start -->

    <div class="my-5 px-4">
        <h2 class="fw-bold h-font text-center">OUR FLIGHTS </h2>
        <div class="h-line bg-dark"></div>
    </div>

    <div class="container">
        <div class="row">

        <div class="col-lg-1 col-md-12 mb-lg-0 mb-4">
            
        </div>

        <?php
            // Get current page number from URL, default is 1
            $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
            $limit = 5; // Number of posts per page
            $offset = ($page - 1) * $limit;

            // Fetch total number of airplane for pagination count
            $total_airplane_result = mysqli_query($con, "SELECT COUNT(*) as total FROM `airplane_tickets`");
            $total_airplane_row = mysqli_fetch_assoc($total_airplane_result);
            $total_airplane = $total_airplane_row['total'];
            $total_pages = ceil($total_airplane / $limit);

            // Fetch latest 5 airplane posts
            $sql = "SELECT * FROM `airplane_tickets` ORDER BY `id` DESC LIMIT $limit OFFSET $offset";
            $result = mysqli_query($con, $sql);
        ?>


                <div class="col-lg-10 col-md-12 px-4">
                    <?php while ($row = mysqli_fetch_assoc($result)) : ?>
                        <div class="card mb-4 border-0 shadow">
                            <div class="row g-0 p-3 align-items-center">
                                <div class="col-md-5 mb-lg-0 mb-md-0 mb-3">
                                    <div class="airplane-image">
                                        <img src="admin/<?= $row['image_url']; ?>" class="img-fluid rounded" style="object-fit: cover;">
                                    </div>
                                </div>
                                <div class="col-md-5 px-lg-3 px-md-3 px-0">
                                    <h5 class="mb-3 text-center"><?= $row['airplane_name']; ?></h5>

                                    <div class="features mb-3">
                                        <h6 class="mb-1">Journey Overview</h6>
                                        <span class="badge rounded-pill bg-light text-dark text-wrap">FROM: <?= $row['from_location']; ?></span>
                                        <span class="badge rounded-pill bg-light text-dark text-wrap">TO: <?= $row['to_location']; ?></span>
                                    </div>

                                    <div class="features mb-3">
                                        <h6 class="mb-1">Travel Schedule</h6>
                                        <span class="badge rounded-pill bg-light text-dark text-wrap">DEPARTURE TIME: <?= $row['departure_time']; ?></span>
                                        <span class="badge rounded-pill bg-light text-dark text-wrap">DATE: <?= $row['travel_date']; ?></span>
                                    </div>

                                    <div class="facilities mb-3">
                                        <h6 class="mb-1">Facilities</h6>
                                        <?php 
                                        $facilities = explode(',', $row['facilities']); 
                                        foreach ($facilities as $facility) : ?>
                                            <span class="badge rounded-pill bg-light text-dark text-wrap"><?= trim($facility); ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                </div>

                                <div class="col-md-2 mt-lg-0 mt-md-0 mt-4 text-center">
                                    <h6 class="mb-4">₹<?= $row['price']; ?> Per Seat</h6>
                                    <a href="booking.php" class="btn btn-primary w-100 btn-sm text-white shadow-none mb-2">Book Now</a>
                                    <a href="room_details.php?id=<?php echo $row['id']; ?>" class="btn btn-outline-dark w-100 btn-sm shadow-none">
                                        More Details
                                    </a>

                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>

            </div>
        </div>
    </div>

    <!-- pagination start -->
    <div class="container custom-margin">
            <div class="pagination mt-4">
                <nav>
                    <ul class="pagination justify-content-center">
                        <?php if ($page > 1): ?>
                            <li class="page-item">
                                <a class="page-link" href="?page=<?= $page - 1; ?>">Previous</a>
                            </li>
                        <?php endif; ?>

                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                            <li class="page-item <?= $i == $page ? 'active' : ''; ?>">
                                <a class="page-link" href="?page=<?= $i; ?>"><?= $i; ?></a>
                            </li>
                        <?php endfor; ?>

                        <?php if ($page < $total_pages): ?>
                            <li class="page-item">
                                <a class="page-link" href="?page=<?= $page + 1; ?>">Next</a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>
            </div>
    </div>
    <!-- pagination end -->

    <!-- airplane sugeestions section end -->

    <!-- Why Choose OUR SECTION start -->
    <h2 class="mt-2 p-4 mb-4 text-center h-font" id="our_services">
        Why Book Flights With <b class="h-font text-primary">QuickBooking.com?</b>
    </h2>

    <div class="container my-5">
        <div class="row g-4">
            <div class="col-lg-3 col-md-6 px-4">
                <div class="card border-light shadow text-center p-3 a_card">
                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px;">
                        <img src="https://cdn-icons-png.flaticon.com/512/3062/3062634.png" alt="Flight Options" class="img-fluid" style="width: 40px;">
                    </div>
                    <h5 class="fw-bold">Extensive Flight Options</h5>
                    <p class="text-muted">Choose from multiple airlines and routes for a smooth travel experience.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 px-4">
                <div class="card border-light shadow text-center p-3 a_card">
                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px;">
                        <img src="https://cdn-icons-png.flaticon.com/512/726/726476.png" alt="Discount" class="img-fluid" style="width: 40px;">
                    </div>
                    <h5 class="fw-bold">Best Deals on Flights</h5>
                    <p class="text-muted">Book flights at the lowest fares with exclusive offers and discounts.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 px-4">
                <div class="card border-light shadow text-center p-3 a_card">
                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px;">
                        <img src="https://cdn-icons-png.flaticon.com/512/1365/1365307.png" alt="Ratings" class="img-fluid" style="width: 40px;">
                    </div>
                    <h5 class="fw-bold">Trusted Airline Ratings</h5>
                    <p class="text-muted">Fly with top-rated airlines, trusted by millions of happy travelers.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 px-4">
                <div class="card border-light shadow text-center p-3 a_card">
                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px;">
                        <img src="https://cdn-icons-png.flaticon.com/512/13636/13636417.png"" alt="Convenience" class="img-fluid" style="width: 40px;">
                    </div>
                    <h5 class="fw-bold">Easy Booking & Support</h5>
                    <p class="text-muted">Enjoy a seamless booking process and 24/7 customer assistance.</p>
                </div>
            </div>
        </div>
    </div>
    <!-- Why Choose OUR SECTION End -->

    <?php include'req/footer.php' ?>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    
    <script src="js/script.js"></script>
    <script>
    const cities = [
        "Delhi", "Mumbai", "Bangalore", "Chennai", "Kolkata", "Mysore", "Banaras", "Pune", "Hyderabad", "Ahmedabad",
        "Jaipur", "Lucknow", "Patna", "Bhopal", "Indore", "Goa", "Guwahati", "Dehradun", "Varanasi", "Amritsar",
        "Nagpur", "Coimbatore", "Visakhapatnam", "Kochi", "Thiruvananthapuram", "Madurai", "Ranchi", "Raipur",
        "Bhubaneswar", "Srinagar", "Chandigarh", "Agartala", "Imphal", "Shillong", "Bagdogra", "Port Blair",
        "Tirupati", "Vadodara", "Mangalore", "Aurangabad", "Surat", "Jodhpur", "Udaipur", "Gaya", "Kannur",
        "Belgaum", "Tiruchirappalli", "Jammu", "Dibrugarh", "Siliguri", "Jalgaon", "Shirdi", "Bareilly", 
        "Dharamshala", "Kishangarh", "Hubballi", "Kolhapur", "Jabalpur", "Bilaspur", "Kurnool", "Tezpur",
        "Jharsuguda", "Pasighat", "Dimapur", "Lilabari"
    ];

    function setupSearch(inputId, suggestionId, otherInputId) {
        const input = document.getElementById(inputId),
                suggestionBox = document.getElementById(suggestionId),
                otherInput = document.getElementById(otherInputId);

        input.addEventListener("input", () => showSuggestions(input, suggestionBox, otherInput.value));
        document.addEventListener("click", e => {
            if (!input.contains(e.target) && !suggestionBox.contains(e.target)) suggestionBox.innerHTML = "";
        });
    }

    function showSuggestions(input, suggestionBox, excludeCity) {
        const query = input.value.toLowerCase();
        suggestionBox.innerHTML = "";
        if (!query) return;

        cities.filter(city => city.toLowerCase().includes(query) && city.toLowerCase() !== excludeCity.toLowerCase())
                .forEach(city => {
                    const div = document.createElement("div");
                    div.textContent = city;
                    div.onclick = () => { input.value = city; suggestionBox.innerHTML = ""; };
                    suggestionBox.appendChild(div);
                });
    }

    setupSearch("fromCity", "fromSuggestions", "toCity");
    setupSearch("toCity", "toSuggestions", "fromCity");
</script>






</body>
</html>