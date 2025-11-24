<?php require('db_connection.php'); ?>

<?php
// Fetch user count
$sql = "SELECT COUNT(*) as total_users FROM users WHERE 1";
$result = $con->query($sql);
$row = $result->fetch_assoc();
$total_users = $row['total_users'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QUICK BOOKING - About Us</title>
    <?php include 'req/links.php' ?>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
</head>
<style>
    .pop:hover{
        border-top-color: #0056b3 !important;
        transform: scale(1.03);
        transition: all 0.3;
    }

    .box:hover{
        border-top-color: #0056b3 !important;
    }
</style>
<body class="bg-light">
    <!-- NAV LINK HERE -->
    <?php include 'req/nav.php'; ?>

    <div class="my-5 px-4">
        <h2 class="fw-bold h-font text-center">ABOUT US</h2>
        <div class="h-line bg-dark"></div>
        <p class="text-center mt-3">
        "Welcome to QuickBooking, your one-stop solution for hassle-free travel bookings. 
        Whether you're looking for the best deals on tickets, comfortable hotel stays, 
        or <br>customized travel packages, we make your journey seamless and enjoyable. 
        Plan your next trip with confidence and convenience!"
        </p>
    </div>

    <div class="container">
        <div class="row justify-content-between align-items-center">
            <div class="col-lg-6 col-md-5 mb-4 order-lg-1 order-md-1 order-2">
                <h3 class="mb-3">Lorem ipsum dolor sit.</h3>
                <p>
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. 
                    Deserunt omnis, nisi nemo voluptate eligendi aspernatur nihil.
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. 
                    Deserunt omnis, nisi nemo voluptate eligendi aspernatur nihil.
                </p>
            </div>
            <div class="col-lg-5 col-md-5 mb-4 order-lg-2 order-md-2 order-1">
                <img src="images/about/rahul.jpeg" alt="RAHUL PIC" class="w-100">
            </div>
        </div>
    </div>

    <div class="container mt-5">
        <div class="row">
            <div class="col-lg-3 col-md-6 mb-4 px-4s">
                <div class="bg-white rounded shadow p-4 border-top border-4 text-center box">
                    <img src="images/about/hotel.svg" width="70px">
                    <h4 class="mt-3">100+ ROOMS</h4>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4 px-4s">
                <div class="bg-white rounded shadow p-4 border-top border-4 text-center box">
                    <img src="images/about/customers.svg" width="70px">
                    <h4 class="mt-3"><?php echo $total_users; ?>+ Users</h4>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4 px-4s">
                <div class="bg-white rounded shadow p-4 border-top border-4 text-center box">
                    <img src="images/about/rating.svg" width="70px">
                    <h4 class="mt-3">150+ REVIEWS</h4>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4 px-4s">
                <div class="bg-white rounded shadow p-4 border-top border-4 text-center box">
                    <img src="images/about/staff.svg" width="70px">
                    <h4 class="mt-3">200+ STAFFS</h4>
                </div>
            </div>
        </div>
    </div>

    <h3 class="my-5 fw-bold text-center h-font">MANAGEMENT TEAM</h3>
    
    <div class="container px-4">
        <div class="swiper mySwiper">
            <div class="swiper-wrapper mb-5 ">
                <div class="swiper-slide bg-white text-center overflow-hidden rounded">
                    <img src="images/about/team.jpg" class="w-100">
                    <h5 class="mt-2">Random Name</h5>
                </div>
                <div class="swiper-slide bg-white text-center overflow-hidden rounded">
                <img src="images/about/team.jpg" class="w-100">
                <h5 class="mt-2">Random Name</h5>
                </div>
                <div class="swiper-slide bg-white text-center overflow-hidden rounded">
                <img src="images/about/team.jpg" class="w-100">
                <h5 class="mt-2">Random Name</h5>
                </div>
                <div class="swiper-slide bg-white text-center overflow-hidden rounded">
                <img src="images/about/team.jpg" class="w-100">
                <h5 class="mt-2">Random Name</h5>
                </div>
                <div class="swiper-slide bg-white text-center overflow-hidden rounded">
                <img src="images/about/team.jpg" class="w-100">
                <h5 class="mt-2">Random Name</h5>
                </div>
            </div>
        <div class="swiper-pagination"></div>
        </div>
    </div>

    <!-- FOOTER LINK HERE -->
    <?php include 'req/footer.php' ?>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <script>
        var swiper = new Swiper(".mySwiper", {
            slidesPerView: 4,
            spaceBetween: 40,
            pagination: {
                el: ".swiper-pagination",
            },
            breakpoints: {
            320: {
                slidesPerView: "1",
            },
            640: {
                slidesPerView: "1",
            },
            768: {
                slidesPerView: "3",
            },
            1024: {
                slidesPerView: "4",
            },
        }
        });
    </script>
</body>
</html>