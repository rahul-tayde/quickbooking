<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QUICK BOOKING - HOME</title>
    <?php include 'req/links.php' ?>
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


    @media screen and (max-width: 575px) {
        .availability-form{
            margin: 0px;
            padding: 35px !important;
            
        }
        .s-offers-cards{
            margin: 0px;
            padding: 25px !important;
        }
    }
</style>
<body class="bg-light darkmode">
<?php include 'req/nav.php'; ?>

<!-- Carousel / Image Slider Start -->
<div class="container-fluid p-0">
            <!-- Swiper -->
    <div class="swiper swiper-container">
        <div class="swiper-wrapper">
            <div class="swiper-slide">
                <img src="images/slider-img/1.gif" class="w-100 d-block"/>
            </div>
            <div class="swiper-slide">
                <img src="images/slider-img/2.gif" class="w-100 d-block"/>
            </div>
            <div class="swiper-slide">
                <img src="images/slider-img/3.gif" class="w-100 d-block" />
            </div>
            <div class="swiper-slide">
                <img src="images/slider-img/4.gif" class="w-100 d-block" />
            </div>
            <div class="swiper-slide">
                <img src="images/slider-img/5.gif" class="w-100 d-block" />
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
                            <option value="Bus">Bus</option>
                            <option value="Train">Train</option>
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


<!-- CHECK AVAILABILITY END HERE -->

    <!-- SPECIAL OFFERS SECTION START HERE -->
    
    <div class="s-offers-cards">
        <div class="container bg-white mt-5 shadow rounded">
            <!-- Heading div start-->
            <div class="py-3 mt-2 mb-1">
                <h2 class="fw-bold h-font text-center">SPECIAL OFFERS</h2>
                <div class="h-line bg-dark"></div>
            </div>
            <!-- Heading div end -->

            <div class="row" id="offers-container">
                <!-- OFFERS CARDS START -->
                <div class="col-lg-6">
                    <div class="card mb-3 m-2">
                        <div class="row g-0">
                            <div class="col-md-4">
                                <img src="images/s_offers/s_o_1.png" class="img-fluid rounded-start p-2" alt="..." style="width:100%; height:100%">
                            </div>
                            <div class="d-flex col-md-8">
                                <div class="card-body">
                                    <h5 class="card-title">Grab FLAT 30% OFF</h5>
                                    <p class="card-text">30% OFF on Domestic Flights For Your First Flights.</p>
                                    <a href="#"><button class="btn btn-primary">READ MORE</button></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="card mb-3 m-2">
                        <div class="row g-0">
                            <div class="col-md-4">
                                <img src="images/s_offers/s_o_2.png" class="img-fluid rounded-start p-2" alt="..." style="width:100%; height:100%">
                            </div>
                            <div class="col-md-8">
                                <div class="card-body">
                                    <h5 class="card-title">20% Off On PACKAGES</h5>
                                    <p class="card-text">Book now with Quick Booking for top travel and savings!</p>
                                    <a href="#"><button class="btn btn-primary">READ MORE</button></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- OFFERS CARDS END -->

                <!-- Container for additional offers -->
                
                    <div id="more-offers-container"></div>
                

                <!-- OFFER PAGE BTN LINK SECTION START -->
                <div class="d-flex justify-content-end p-4">
                    <button class="btn btn-primary" id="moreOffersBtn" onclick="showMoreOffers()">MORE OFFERS</button>
                </div>
                <!-- OFFER PAGE BTN LINK SECTION END -->
            </div>
        </div>
    </div>

    <!-- SPECIAL OFFERS SECTION END HERE -->

    <!-- OUR SERVICES START HERE -->
    
    <h2 class="mt-3 pt-4 mb-4 text-center h-font" id="our_services">OUR SERVICES</h2>
    
    <div class="container">
        <div class="row justify-content-evenly px-lg-0 px-md-0 px-5">
            <div class="col-lg-2 col-md-2 text-center bg-white rounded shadow py-4 my-4">
                <a href="airplane.php"><img src="images/common-img/services/airplane.png" alt="airplane" width="80px"></a>
                <h5 class="mt-3">Airplane</h5>
            </div>
            <div class="col-lg-2 col-md-2 text-center bg-white rounded shadow py-4 my-4">
                <img src="images/common-img/services/train.png" alt="Train" width="80px">
                <h5 class="mt-3">Train</h5>
            </div>
            <div class="col-lg-2 col-md-2 text-center bg-white rounded shadow py-4 my-4">
            <a href="bus.php"><img src="images/common-img/services/bus.png" alt="Bus" width="80px"></a>
                <h5 class="mt-3">Bus</h5>
            </div>
            <div class="col-lg-2 col-md-2 text-center bg-white rounded shadow py-4 my-4">
                <a href="hotel.php"><img src="images/common-img/services/hotel.png" alt="Hotel" width="80px"></a>
                <h5 class="mt-3">Hotel</h5>
            </div>
            <div class="col-lg-2 col-md-2 text-center bg-white rounded shadow py-4 my-4">
                <a href="special_p.php"><img src="images/common-img/services/special.png" alt="Packages" width="80px"></a>
                <h5 class="mt-3">Packages</h5>
            </div>
        </div>
    </div>

    <!-- OUR SERVICES END HERE -->
    
    <!-- REACH US START HERE -->
    
    <h2 class="mt-2 pt-4 mb-4 text-center h-font">REACH US</h2>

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
                    <a href="tel: +916266085503" class="d-inline-block text-decoration-none text-dark">
                        <i class="bi bi-telephone-fill"></i> +916266085503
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
    
    <!-- FOOTER START HERE -->
    
    <?php include 'req/footer.php' ?>

    <!-- FOOTER END HERE -->

    <!-- JAVASCRIPT START HERE -->

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="js/script.js"></script>
    <script>

    // SPECIAL OFFERS SECTION JS START HERE 

    function showMoreOffers() {

            let moreOffersContainer = document.getElementById("more-offers-container");
            let moreOffersBtn = document.getElementById("moreOffersBtn");
    
            // Check if offers are already added
            if (moreOffersContainer.children.length > 0) {
                return;
            }
    
            let newOffers = `
                <div class="row">
                    <!-- OFFERS CARDS START -->
                    <div class="col-lg-6">
                        <div class="card mb-3 m-2">
                            <div class="row g-0">
                                <div class="col-md-4">
                                    <img src="images/s_offers/s_o_3.png" class="img-fluid rounded-start p-2" alt="..." style="width:100%; height:100%">
                                </div>
                                <div class="d-flex col-md-8">
                                    <div class="card-body">
                                        <h5 class="card-title">Best Summer Travel Deals!</h5>
                                        <p class="card-text">enjoy amazing discounts on vacation packages, flights, and luxury stays.</p>
                                        <a href="#"><button class="btn btn-primary">READ MORE</button></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
    
                    <div class="col-lg-6">
                        <div class="card mb-3 m-2">
                            <div class="row g-0">
                                <div class="col-md-4">
                                    <img src="images/s_offers/s_o_4.png" class="img-fluid rounded-start p-2" alt="..." style="width:100%; height:100%">
                                </div>
                                <div class="col-md-8">
                                    <div class="card-body">
                                        <h5 class="card-title">Save More on Your Stay!</h5>
                                        <p class="card-text">Save more with top-rated budget-friendly hotels.</p>
                                        <a href="#"><button class="btn btn-primary">READ MORE</button></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- OFFERS CARDS END -->
                </div>
            `;
    
            moreOffersContainer.innerHTML = newOffers;
    
            // Hide the "MORE OFFERS" button
            moreOffersBtn.style.display = "none";
        }

    
    // SPECIAL OFFERS SECTION JS END HERE 
    
    </script>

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
    
    <!-- FOR SEARCH INPUT URL -->
    <script>
        document.getElementById("searchForm").addEventListener("submit", function(event) {
            event.preventDefault();

            let from = document.getElementById("fromCity").value.trim();
            let to = document.getElementById("toCity").value.trim();
            let serviceType = document.getElementById("serviceType").value.trim();
            let travelDate = document.getElementById("travelDate").value.trim();
            let passengerCount = document.getElementById("passengerCount").value.trim();

            if (from && to && serviceType && travelDate && passengerCount) {
                // Correct SEO-friendly URL structure
                let seoUrl = `search.php?from=${encodeURIComponent(from)}&to=${encodeURIComponent(to)}&serviceType=${encodeURIComponent(serviceType)}&date=${encodeURIComponent(travelDate)}&passengerCount=${encodeURIComponent(passengerCount)}`;
                
                window.location.href = seoUrl;
            } else {
                alert("Please fill all fields!");
            }
        });
    </script>
<!-- JAVASCRIPT END HERE -->
</body>
</html>