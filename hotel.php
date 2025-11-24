<?php require('db_connection.php'); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QUICK BOOKING - HOTEL</title>
    <?php include 'req/links.php' ?>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
</head>
<style>
    .availability-form{
        margin-top: -50px;
        z-index: 2;
        position: relative;
    }

    @media screen and (max-width: 575px) {
        .availability-form{
            margin: 0px;
            padding: 35px !important;
            
        }
    }

    .a_card:hover {
            transform: translateY(-7px);
            transition: all 0.1s ease-in-out;
            box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.2);
        }
</style>
<body class="bg-light">
    <?php include 'req/nav.php'; ?>
    
    <!-- Carousel / Image Slider Start -->
    <div class="container-fluid p-0">
                <!-- Swiper -->
        <div class="swiper swiper-container">
            <div class="swiper-wrapper">
            <div class="swiper-slide">
                <img src="images/slider-img/hotel/1.gif" class="w-100 d-block"/>
            </div>
            <div class="swiper-slide">
                <img src="images/slider-img/hotel/2.gif" class="w-100 d-block"/>
            </div>
            <div class="swiper-slide">
                <img src="images/slider-img/hotel/3.gif" class="w-100 d-block" />
            </div>
            <div class="swiper-slide">
                <img src="images/slider-img/hotel/4.gif" class="w-100 d-block" />
            </div>
            </div>
            
        </div>
    </div>

    <!-- Carousel / Image Slider END -->

        <!-- CHECK AVAILABILITY START HERE -->
    
        <div class="container availability-form">
            <div class="row">
                <div class="col-lg-12 bg-white shadow p-4 rounded">
                    <h5 class="mb-4">Check Booking Availability</h5>
                    <form action="demo.php" Method="GET">
                        <div class="row align-items-end">
                            <div class="col-lg-2 mb-3 position-relative">
                                <label class="form-label" style="font-weight: 500;">Location</label>
                                <input type="text" id="fromCity" class="form-control shadow-none" placeholder="Select Origin">
                                <div id="fromSuggestions" class="suggestions"></div>
                            </div>
                            <div class="col-lg-2 mb-3">
                                <label class="form-label " style="font-weight: 500;">Check-in</label>
                                <input type="Date" class="form-control shadow-none">
                            </div>
                            <div class="col-lg-2 mb-3">
                                <label class="form-label " style="font-weight: 500;">Check-out</label>
                                <input type="Date" class="form-control shadow-none">
                            </div>
                            <div class="col-lg-2 mb-3">
                                <label class="form-label" style="font-weight: 500;">Rooms</label>
                                <input type="number" class="form-control shadow-none" placeholder="Enter number" min="1" max="50">
                            </div>
                            <div class="col-lg-3 mb-3 position-relative">
                                <label class="form-label" style="font-weight: 500;">Guests</label>
                                <option class="form-control text-start shadow-none dropdown-toggle" id="guestDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                    Select Guests
                                </option>
                                <div class="dropdown-menu p-3" style="width: 90%;" aria-labelledby="guestDropdown">
                                    <label class="form-label" style="font-weight: 500;">Adult</label>
                                    <input type="number" class="form-control shadow-none mb-2" placeholder="Enter number" min="1" max="50">

                                    <label class="form-label" style="font-weight: 500;">Children</label>
                                    <input type="number" class="form-control shadow-none" placeholder="Enter number" min="0" max="50">
                                </div>
                            </div>
                            <div class="col-lg-1 mb-lg-3 mt-2">
                                <button type="submit" class="btn btn-primary text-white shadow-none">Search</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    <!-- CHECK AVAILABILITY END HERE -->
    <!-- OUR ROOMS START HERE -->
    <h2 class="mt-5 pt-4 mb-4 text-center h-font">OUR ROOMS</h2>

    <div class="container">
        <div class="row">
            <div class="col-lg-4 col-md-6 my-3">
                <div class="card border-0 shadow" style="max-width: 350px; margin:auto;">
                    <img src="images/Hotel-img/rooms/1.jpg" class="card-img-top" alt="card Images">
                    <div class="card-body">
                        <h5>Simple Room name</h5>
                        <h6 class="mb-4">₹200 pre night</h6>
                        <div class="features mb-4">
                            <h6 class="mb-1">Features</h6>
                            <span class="badge rounded-pill bg-light text-dark text-wrap">
                                2 Room
                            </span>
                            <span class="badge rounded-pill bg-light text-dark text-wrap">
                                1 Bathroom
                            </span>
                            <span class="badge rounded-pill bg-light text-dark text-wrap">
                                1 Balcony
                            </span>
                            <span class="badge rounded-pill bg-light text-dark text-wrap">
                                3 Sofa
                            </span>
                        </div>
                        <div class="facilities mb-4">
                        <h6 class="mb-1">Facilities</h6>
                            <span class="badge rounded-pill bg-light text-dark text-wrap">
                                Wifi
                            </span>
                            <span class="badge rounded-pill bg-light text-dark text-wrap">
                                Television
                            </span>
                            <span class="badge rounded-pill bg-light text-dark text-wrap">
                                AC
                            </span>
                            <span class="badge rounded-pill bg-light text-dark text-wrap">
                                Room Heater
                            </span>
                        </div>
                        <div class="guests mb-4">
                        <h6 class="mb-1">Guests</h6>
                            <span class="badge rounded-pill bg-light text-dark text-wrap">
                                5 Adults
                            </span>
                            <span class="badge rounded-pill bg-light text-dark text-wrap">
                                4 Children
                            </span>
                        </div>
                        <div class="rating mb-4">
                        <h6 class="mb-1">Rating</h6>
                        <span class="badge rounded-pill bg-light">
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-fill text-warning"></i>
                        </span>
                        </div>
                        <div class="d-flex justify-content-evenly mb-2">
                        <a href="#" class="btn btn-primary btn-sm text-white shadow-none">Book Now</a>
                        <a href="#" class="btn btn-outline-dark btn-sm shadow-none">More Details</a>
                    </div>
                    </div>
                </div>

            </div>

            <div class="col-lg-4 col-md-6 my-3">
                <div class="card border-0 shadow" style="max-width: 350px; margin:auto;">
                    <img src="images/Hotel-img/rooms/1.jpg" class="card-img-top" alt="card Images">
                    <div class="card-body">
                        <h5>Simple Room name</h5>
                        <h6 class="mb-4">₹200 pre night</h6>
                        <div class="features mb-4">
                            <h6 class="mb-1">Features</h6>
                            <span class="badge rounded-pill bg-light text-dark text-wrap">
                                2 Room
                            </span>
                            <span class="badge rounded-pill bg-light text-dark text-wrap">
                                1 Bathroom
                            </span>
                            <span class="badge rounded-pill bg-light text-dark text-wrap">
                                1 Balcony
                            </span>
                            <span class="badge rounded-pill bg-light text-dark text-wrap">
                                3 Sofa
                            </span>
                        </div>
                        <div class="facilities mb-4">
                        <h6 class="mb-1">Facilities</h6>
                            <span class="badge rounded-pill bg-light text-dark text-wrap">
                                Wifi
                            </span>
                            <span class="badge rounded-pill bg-light text-dark text-wrap">
                                Television
                            </span>
                            <span class="badge rounded-pill bg-light text-dark text-wrap">
                                AC
                            </span>
                            <span class="badge rounded-pill bg-light text-dark text-wrap">
                                Room Heater
                            </span>
                        </div>
                        <div class="guests mb-4">
                        <h6 class="mb-1">Guests</h6>
                            <span class="badge rounded-pill bg-light text-dark text-wrap">
                                5 Adults
                            </span>
                            <span class="badge rounded-pill bg-light text-dark text-wrap">
                                4 Children
                            </span>
                        </div>
                        <div class="rating mb-4">
                        <h6 class="mb-1">Rating</h6>
                        <span class="badge rounded-pill bg-light">
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-fill text-warning"></i>
                        </span>
                        </div>
                        <div class="d-flex justify-content-evenly mb-2">
                        <a href="#" class="btn btn-primary btn-sm text-white shadow-none">Book Now</a>
                        <a href="#" class="btn btn-outline-dark btn-sm shadow-none">More Details</a>
                    </div>
                    </div>
                </div>

            </div>

            <div class="col-lg-4 col-md-6 my-3">
                <div class="card border-0 shadow" style="max-width: 350px; margin:auto;">
                    <img src="images/Hotel-img/rooms/1.jpg" class="card-img-top" alt="card Images">
                    <div class="card-body">
                        <h5>Simple Room name</h5>
                        <h6 class="mb-4">₹200 pre night</h6>
                        <div class="features mb-4">
                            <h6 class="mb-1">Features</h6>
                            <span class="badge rounded-pill bg-light text-dark text-wrap">
                                2 Room
                            </span>
                            <span class="badge rounded-pill bg-light text-dark text-wrap">
                                1 Bathroom
                            </span>
                            <span class="badge rounded-pill bg-light text-dark text-wrap">
                                1 Balcony
                            </span>
                            <span class="badge rounded-pill bg-light text-dark text-wrap">
                                3 Sofa
                            </span>
                        </div>
                        <div class="facilities mb-4">
                        <h6 class="mb-1">Facilities</h6>
                            <span class="badge rounded-pill bg-light text-dark text-wrap">
                                Wifi
                            </span>
                            <span class="badge rounded-pill bg-light text-dark text-wrap">
                                Television
                            </span>
                            <span class="badge rounded-pill bg-light text-dark text-wrap">
                                AC
                            </span>
                            <span class="badge rounded-pill bg-light text-dark text-wrap">
                                Room Heater
                            </span>
                        </div>
                        <div class="guests mb-4">
                        <h6 class="mb-1">Guests</h6>
                            <span class="badge rounded-pill bg-light text-dark text-wrap">
                                5 Adults
                            </span>
                            <span class="badge rounded-pill bg-light text-dark text-wrap">
                                4 Children
                            </span>
                        </div>
                        <div class="rating mb-4">
                        <h6 class="mb-1">Rating</h6>
                        <span class="badge rounded-pill bg-light">
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-fill text-warning"></i>
                        </span>
                        </div>
                        <div class="d-flex justify-content-evenly mb-2">
                        <a href="#" class="btn btn-primary btn-sm text-white shadow-none">Book Now</a>
                        <a href="#" class="btn btn-outline-dark btn-sm shadow-none">More Details</a>
                    </div>
                    </div>
                </div>

            </div>

            <div class="col-lg-12 text-center mt-5">
                <a href="rooms.php" class="btn btn-sm btn-outline-dark rounded-0 fw-bold shadow-none">More  Rooms >>></a>
            </div>
        </div>
    </div>

    <!-- OUR ROOMS END HERE -->

    <!-- Rooms sugeestions section start -->

    <div class="my-5 px-4">
        <h2 class="fw-bold h-font text-center">OUR ROOMS </h2>
        <div class="h-line bg-dark"></div>
    </div>

    <div class="container">
        <div class="row">

            <div class="col-lg-3 col-md-12 mb-lg-0 mb-4">
                <nav class="navbar navbar-expand-lg navbar-light bg-white">
                    <div class="container-fluid flex-lg-column align-items-stretch">
                        <h4 class="mt-2 fw-bold">FILTERS</h4>
                        <button class="navbar-toggler shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#filterDropdown" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                        </button>
                        <div class="collapse navbar-collapse flex-column mt-2 align-items-stretch" id="filterDropdown">
                            <div class="border bg-light p-3 rounded mb-3">
                                <h5 class="mb-3" style="font-size: 18px;">CHECK AVAILABILITY</h5>
                                <label class="form-label">Check-in</label>
                                <input type="Date" class="form-control shadow-none mb-3">
                                <label class="form-label">Check-out</label>
                                <input type="Date" class="form-control shadow-none">
                            </div>
                            <div class="border bg-light p-3 rounded mb-3">
                                <h5 class="mb-3" style="font-size: 18px;">FACILITIES</h5>
                                <div class="mb-2">
                                    <input type="checkbox" id="f1" class="form-check-input shadow-none me-1">
                                    <label class="form-check-label" for="f1">Facilty one</label>
                                </div>
                                <div class="mb-2">
                                    <input type="checkbox" id="f2" class="form-check-input shadow-none me-1">
                                    <label class="form-check-label" for="f2">Facilty two</label>
                                </div>
                                <div class="mb-2">
                                    <input type="checkbox" id="f3" class="form-check-input shadow-none me-1">
                                    <label class="form-check-label" for="f3">Facilty three</label>
                                </div>
                            </div>
                            <div class="border bg-light p-3 rounded mb-3">
                                <h5 class="mb-3" style="font-size: 18px;">GUESTS</h5>
                                <div class="d-flex">
                                    <div class="me-3">
                                        <label class="form-label">Adults</label>
                                        <input type="numbers" class="form-control shadow-none">
                                    </div>
                                    <div>
                                        <label class="form-label">Children</label>
                                        <input type="numbers" class="form-control shadow-none">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </nav>
            </div>

            <?php
    // Get current page number from URL, default is 1
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $limit = 5; // Number of posts per page
    $offset = ($page - 1) * $limit;

    // Fetch total number of rooms for pagination count
    $total_rooms_result = mysqli_query($con, "SELECT COUNT(*) as total FROM `rooms`");
    $total_rooms_row = mysqli_fetch_assoc($total_rooms_result);
    $total_rooms = $total_rooms_row['total'];
    $total_pages = ceil($total_rooms / $limit);

    // Fetch latest 10 room posts
    $sql = "SELECT * FROM `rooms` ORDER BY `id` DESC LIMIT $limit OFFSET $offset";
    $result = mysqli_query($con, $sql);
?>


                <div class="col-lg-9 col-md-12 px-4">
                    <?php while ($row = mysqli_fetch_assoc($result)) : ?>
                        <div class="card mb-4 border-0 shadow">
                            <div class="row g-0 p-3 align-items-center">
                                <div class="col-md-5 mb-lg-0 mb-md-0 mb-3">
                                    <img src="admin/uploads/rooms/<?= $row['image']; ?>" class="img-fluid rounded">
                                </div>
                                <div class="col-md-5 px-lg-3 px-md-3 px-0">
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

                                <div class="col-md-2 mt-lg-0 mt-md-0 mt-4 text-center">
                                    <h6 class="mb-4">₹<?= $row['price_per_night']; ?> per night</h6>
                                    <a href="#" class="btn btn-primary w-100 btn-sm text-white shadow-none mb-2">Book Now</a>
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

    <!-- Rooms sugeestions section end -->


    <!-- OUR FACILITIES START HERE -->
    <h2 class="mt-5 pt-4 mb-4 text-center h-font">OUR FACILITIES</h2>
    
    <div class="container">
        <div class="row justify-content-evenly px-lg-0 px-md-0 px-5">
            <div class="col-lg-2 col-md-2 text-center bg-white rounded shadow py-4 my-4">
                <img src="images/Hotel-img/facilities/1.svg" alt="Wifi" width="80px">
                <h5 class="mt-3">Wifi</h5>
            </div>
            <div class="col-lg-2 col-md-2 text-center bg-white rounded shadow py-4 my-4">
                <img src="images/Hotel-img/facilities/2.svg" alt="Wifi" width="80px">
                <h5 class="mt-3">Heater</h5>
            </div>
            <div class="col-lg-2 col-md-2 text-center bg-white rounded shadow py-4 my-4">
                <img src="images/Hotel-img/facilities/3.svg" alt="Wifi" width="80px">
                <h5 class="mt-3">Television</h5>
            </div>
            <div class="col-lg-2 col-md-2 text-center bg-white rounded shadow py-4 my-4">
                <img src="images/Hotel-img/facilities/4.svg" alt="Wifi" width="80px">
                <h5 class="mt-3">Wifi</h5>
            </div>
            <div class="col-lg-2 col-md-2 text-center bg-white rounded shadow py-4 my-4">
                <img src="images/Hotel-img/facilities/5.svg" alt="Wifi" width="80px">
                <h5 class="mt-3">AC</h5>
            </div>
            <div class="col-lg-12 text-center mt-5">
                <a href="h_facilities.php" class="btn btn-sm btn-outline-dark rounded-0 fw-bold shadow-none">More  Facilities >>></a>
            </div>
        </div>
    </div>

    <!-- OUR FACILITIES END HERE -->

    <!-- FEEDBACK START HERE -->
    <h2 class="mt-5 pt-4 mb-4 text-center h-font">FEEDBACK</h2>
    
    <div class="container mt-5">
        <div class="swiper swiper-testimonials">
        <div class="swiper-wrapper mb-5">
        <div class="swiper-slide bg-white p-4">
            <div class="profile d-flex align-items-center mb-3">
                <img src="images/common-img/services/hotel.png" width="30px">
                <h6 class="m-0 ms-2">Random User</h6>
            </div>
            <p>
                Lorem ipsum dolor sit amet consectetur adipisicing elit. 
                Minus dolores dicta voluptate culpa alias autem modi, 
                aut animi cum repellat!
            </p>
            <div class="rating">
                <i class="bi bi-star-fill text-warning"></i>
                <i class="bi bi-star-fill text-warning"></i>
                <i class="bi bi-star-fill text-warning"></i>
                <i class="bi bi-star-fill text-warning"></i>
            </div>
        </div>
        <div class="swiper-slide bg-white p-4">
            <div class="profile d-flex align-items-center mb-3">
                <img src="images/common-img/services/hotel.png" width="30px">
                <h6 class="m-0 ms-2">Random User</h6>
            </div>
            <p>
                Lorem ipsum dolor sit amet consectetur adipisicing elit. 
                Minus dolores dicta voluptate culpa alias autem modi, 
                aut animi cum repellat!
            </p>
            <div class="rating">
                <i class="bi bi-star-fill text-warning"></i>
                <i class="bi bi-star-fill text-warning"></i>
                <i class="bi bi-star-fill text-warning"></i>
                <i class="bi bi-star-fill text-warning"></i>
            </div>
        </div>
        <div class="swiper-slide bg-white p-4">
            <div class="profile d-flex align-items-center mb-3">
                <img src="images/common-img/services/hotel.png" width="30px">
                <h6 class="m-0 ms-2">Random User</h6>
            </div>
            <p>
                Lorem ipsum dolor sit amet consectetur adipisicing elit. 
                Minus dolores dicta voluptate culpa alias autem modi, 
                aut animi cum repellat!
            </p>
            <div class="rating">
                <i class="bi bi-star-fill text-warning"></i>
                <i class="bi bi-star-fill text-warning"></i>
                <i class="bi bi-star-fill text-warning"></i>
                <i class="bi bi-star-fill text-warning"></i>
            </div>
        </div>

        </div>
        <div class="swiper-pagination"></div>
    </div>
    <div class="col-lg-12 text-center mt-5">
        <a href="#" class="btn btn-sm btn-outline-dark rounded-0 fw-bold shadow-none">Know More >>></a>
    </div>
    </div>
    
    <!-- REACH US START HERE -->
    <h2 class="mt-5 pt-4 mb-4 text-center h-font">REACH US</h2>

    <div class="container">
        <div class="row">
            <div class="col-lg-8 col-md-8 p-4 mb-lg-0 mb-3 bg-white rounded">
            <iframe class="w-100 rounded" height="320px" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d30773392.078304354!2d61.028322527582496!3d19.690576264827094!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30635ff06b92b791%3A0xd78c4fa1854213a6!2sIndia!5e0!3m2!1sen!2sin!4v1738921392176!5m2!1sen!2sin" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
            <div class="col-lg-4 col-md-4">
                <div class="bg-white p-4 rounded mb-4">
                    <h5>Call Us</h5>
                    <a href="tel: +919301723062" class="d-inline-block mb-2 text-decoration-none text-dark">
                        <i class="bi bi-telephone-fill"></i> +919301723062
                    </a>
                    <br>
                    <a href="tel: +919301723062" class="d-inline-block text-decoration-none text-dark">
                        <i class="bi bi-telephone-fill"></i> +919301723062
                    </a>
                </div>
                
                <div class="bg-white p-4 rounded mb-4">
                    <h5>Follow Us</h5>
                    <a href="#" class="d-inline-block mb-3">
                        <span class="badge bg-light text-dark fs-6 p-2">
                            <i class="bi bi-twitter-x me-1"></i> Twitter-X
                        </span>
                    </a>
                    <br>
                    <a href="#" class="d-inline-block mb-3">
                        <span class="badge bg-light text-dark fs-6 p-2">
                            <i class="bi bi-facebook me-1"></i> Facebook
                        </span>
                    </a>
                    <br>
                    <a href="#" class="d-inline-block">
                        <span class="badge bg-light text-dark fs-6 p-2">
                            <i class="bi bi-instagram me-1"></i> Instagram
                        </span>
                    </a>
                    
                </div>
            </div>
        </div>
    </div>
    <!-- REACH US END HERE -->

    <!-- Why Choose OUR SECTION start -->
    <h2 class="mt-2 p-4 mb-4 text-center h-font" id="our_services">
    Why Book Hotels With <b class="h-font text-primary">QuickBooking.com?</b>
    </h2>
    
    <div class="container my-5">
        <div class="row g-4">
            <div class="col-lg-3 col-md-6 px-4">
                <div class="card border-light shadow text-center p-3 a_card">
                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px;">
                        <img src="https://cdn-icons-png.flaticon.com/512/685/685680.png" alt="Hotel" class="img-fluid" style="width: 40px;">
                    </div>
                    <h5 class="fw-bold">Extensive Hotel Options</h5>
                    <p class="text-muted">Find the best hotels in top destinations and enjoy a perfect stay.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 px-4">
                <div class="card border-light shadow text-center p-3 a_card">
                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px;">
                        <img src="https://cdn-icons-png.flaticon.com/512/1041/1041887.png" alt="Discount" class="img-fluid" style="width: 40px;">
                    </div>
                    <h5 class="fw-bold">Save On Your Hotel</h5>
                    <p class="text-muted">Book hotels with great offers, discount and amazing experience.
                    </p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 px-4">
                <div class="card border-light shadow text-center p-3 a_card">
                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px;">
                        <img src="https://cdn-icons-png.flaticon.com/512/179/179251.png" alt="Ratings" class="img-fluid" style="width: 40px;">
                    </div>
                    <h5 class="fw-bold">Hotel Ratings</h5>
                    <p class="text-muted">All our hotels have good ratings on Trip Advisor and are recommended by users.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 px-4">
                <div class="card border-light shadow text-center p-3 a_card">
                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px;">
                        <img src="https://cdn-icons-png.flaticon.com/512/3014/3014736.png" alt="Best Price" class="img-fluid" style="width: 40px;">
                    </div>
                    <h5 class="fw-bold">Best Price</h5>
                    <p class="text-muted">Get excellent hotels and resorts at the best prices to pamper your desires hotel.</p>
                </div>
            </div>
        </div>
    </div>
    <!-- Why Choose OUR SECTION End -->
    
    <!-- FOOTER START HERE -->
    <?php include 'req/footer.php' ?>

    <!-- FOOTER END HERE -->

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    
    <script src="js/script.js"></script>
</body>
</html>