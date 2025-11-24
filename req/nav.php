<?php include 'req/config.php' ?>

<nav class="navbar navbar-expand-lg navbar-light bg-white px-lg-3 py-lg-2 shadow-sm sticky-top">
    <div class="container-fluid">
        <a class="navbar-brand me-5 fw-bold fs-3 h-font" href="index.php">QuickBooking</a>
        <button class="navbar-toggler shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            
            <!-- NAV LINKS OPTIONS -->
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link active me-2" href="index.php"><i class="bi bi-house-fill"></i> HOME</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-globe-central-south-asia"></i> SERVICES
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                        <li><a class="dropdown-item" href="airplane.php"><i class="fa-solid fa-plane-departure"></i> AIRPLANE</a></li>
                        <li><a class="dropdown-item" href="train.php"><i class="fa-solid fa-train-subway"></i> TRAIN</a></li>
                        <li><a class="dropdown-item" href="bus.php"><i class="fa-solid fa-bus"></i> BUS</a></li>
                        <li><a class="dropdown-item" href="hotel.php"><i class="fa-solid fa-hotel"></i> HOTEL</a></li>
                        <li><a class="dropdown-item" href="special_p.php"><i class="bi bi-tag-fill"></i> SPECIAL PACKAGES</a></li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link me-2" href="contact.php"><i class="bi bi-telephone-fill"></i> CONTACT US</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link me-2" href="about.php"><i class="bi bi-info-circle-fill"></i> ABOUT US</a>
                </li>
            </ul>

            <!-- USER AUTH -->
            <div class="d-flex">
            
                <?php if (isset($_SESSION['user_id'])) { ?>
                    <!-- Profile Icon with Dropdown -->
                    <div class="dropdown">
                        <a href="#" class="btn btn-outline-dark dropdown-toggle" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle"></i> Profile
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                            <li><a class="dropdown-item" href="profile.php"><i class="bi bi-person-fill"></i> My Profile</a></li>
                            <li><a class="dropdown-item" href="my_bookings.php"><i class="bi bi-card-list"></i> My Bookings</a></li>
                            <li><a class="dropdown-item text-danger" href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
                        </ul>
                    </div>
                <?php } else { ?>
                    <!-- Show Login and Register buttons -->
                    <a href="login.php" class="btn btn-outline-dark shadow-none me-lg-3 me-2">Login</a>
                    <a href="register.php" class="btn btn-outline-dark shadow-none">Register</a>
                <?php } ?>
            </div>
        </div>
    </div>
</nav>


    <!--LOGIN Modal -->
<div class="modal fade" id="loginModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
<div class="modal-dialog">
    <div class="modal-content">
        <form action="#">
        <div class="modal-header">
            <h5 class="modal-title d-flex align-items-center">
                <i class="bi bi-person-circle fs-3 me-2 "></i> User Login</h5>
            <button type="reset" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <div class="mb-3">
                <label class="form-label">Email address</label>
                <input type="email" class="form-control shadow-none">
            </div>
            <div class="mb-4">
                <label class="form-label">Password</label>
                <input type="password" class="form-control">
            </div>
            <div class="d-flex align-items-center justify-content-between mb-2">
                <button type="submit" class="btn btn-dark shadow-none">Login</button>
                <a href="javascript: void(0)" class="text-secondary text-decoration-none">Forgot Password?</a>
            </div>
        </div>
        
        </form>
    </div>
</div>
</div>

<!--REGISTER Modal -->
<div class="modal fade" id="registerModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="#">
            <div class="modal-header">
                <h5 class="modal-title d-flex align-items-center">
                    <i class="bi bi-person-lines-fill fs-3 me-2"></i> User Registration</h5>
                <button type="reset" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
            <span class="badge rounded-pill bg-light text-dark mb-3 text-wrap lh-base">
                Note : Your Details Must match With your ID (Aadhaar Card, passport, driving licence etc.) that will be required during check-in.
            </span>
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-6 ps-0 mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" class="form-control shadow-none">
                    </div>
                    <div class="col-md-6 p-0 mb-3">
                        <label class="form-label">Email address</label>
                        <input type="email" class="form-control shadow-none">
                    </div>
                    <div class="col-md-6 ps-0 mb-3">
                        <label class="form-label">Phone Number</label>
                        <input type="number" class="form-control shadow-none">
                    </div>
                    <div class="col-md-6 p-0 mb-3">
                        <label class="form-label">Picture</label>
                        <input type="file" class="form-control shadow-none">
                    </div>
                    <div class="col-md-12 p-0 mb-3">
                        <label class="form-label">Address</label>
                        <textarea class="form-control shadow-none" rows="1"></textarea>
                    </div>
                    <div class="col-md-6 ps-0 mb-3">
                        <label class="form-label">Pincode</label>
                        <input type="number" class="form-control shadow-none">
                    </div>
                    <div class="col-md-6 p-0 mb-3">
                        <label class="form-label">Date of Birth</label>
                        <input type="Date" class="form-control shadow-none">
                    </div>
                    <div class="col-md-6 ps-0 mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" class="form-control shadow-none">
                    </div>
                    <div class="col-md-6 p-0 mb-3">
                        <label class="form-label">Confirm Password</label>
                        <input type="password" class="form-control shadow-none">
                    </div>
                </div>
                <div class="text-center my-1">
                    <button type="submit" class="btn btn-dark shadow-none">REGISTER</button>
                </div>
            </div>



                
            </div>
            
            </form>
        </div>
    </div>
</div>











    <!--  DROP DOWN 
    
    <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                Dropdown
            </a>
            <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                <li><a class="dropdown-item" href="#">Action</a></li>
                <li><a class="dropdown-item" href="#">Another action</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="#">Something else here</a></li>
            </ul>
            </li>
            <li class="nav-item">
            <a class="nav-link disabled" href="#" tabindex="-1" aria-disabled="true">Disabled</a>
            </li>


            <form class="d-flex">
            <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
            <button class="btn btn-outline-success" type="submit">Search</button>
        </form>
    -->