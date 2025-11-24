
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QUICKBOOKING - CONTACT US</title>
    <?php include 'req/links.php' ?>
</head>
<style>
    .pop:hover{
        border-top-color: #0056b3 !important;
        transform: scale(1.03);
        transition: all 0.3;
    }
</style>
<body class="bg-light">
    <!-- NAV LINK HERE -->
    <?php include 'req/nav.php'; ?>

    <div class="my-5 px-4">
        <h2 class="fw-bold h-font text-center">CONTACT US</h2>
        <div class="h-line bg-dark"></div>
        <p class="text-center mt-3">
        "Have questions or need assistance? We're here to help! Reach out to 
        QuickBooking for ticket reservations, hotel bookings,or any 
        travel-related queries. <br>Our team is dedicated to providing you with 
        the best service to ensure a smooth and memorable travel experience."
        </p>
    </div>

    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-md-6 mb-5 px-4">
                <div class="bg-white rounded shadow p-4 ">
                    <iframe class="w-100 rounded mb-4" height="320px" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d30773392.078304354!2d61.028322527582496!3d19.690576264827094!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30635ff06b92b791%3A0xd78c4fa1854213a6!2sIndia!5e0!3m2!1sen!2sin!4v1738921392176!5m2!1sen!2sin" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    <h5>Address</h5>
                    <a href="https://maps.app.goo.gl/RvQ6AKUKSJ68nfjk6" target="_blank" class="d-inline-block text-decoration-none text-dark">
                    <i class="bi bi-geo-alt-fill"></i> Bus stand, Burhanpur, M.P 450331. 
                    </a>
                    <h5 class="mt-4">Call Us</h5>
                    <a href="tel: +919301723062" class="d-inline-block mb-2 text-decoration-none text-dark">
                        <i class="bi bi-telephone-fill"></i> +919301723062
                    </a>
                    <br>
                    <a href="tel: +919301723062" class="d-inline-block mb-2 text-decoration-none text-dark">
                        <i class="bi bi-telephone-fill"></i> +919301723062
                    </a>
                    <h5 class="mt-4">Email</h5>
                    <a href="mailto: tayderahul659@gmail.com" class="d-inline-block mb-2 text-decoration-none text-dark">
                        <i class="bi bi-envelope-fill"></i> tayderahul659@gmail.com
                    </a>
                    <h5 class="mt-4">Follow Us</h5>
                    <a href="#" class="d-inline-block text-dark fs-5 me-2">
                        <i class="bi bi-twitter-x me-1"></i>
                    </a>
                    <a href="#" class="d-inline-block text-dark fs-5 me-2">
                        <i class="bi bi-facebook me-1"></i>
                    </a>
                    <a href="#" class="d-inline-block text-dark fs-5">
                        <i class="bi bi-instagram me-1"></i>
                    </a>
                </div>
            </div>
            <div class="col-lg-6 col-md-6 px-4">
                <div class="bg-white rounded shadow p-4">
                    <form>
                        <h5>Send a message</h5>
                        <div class="mt-3">
                            <label class="form-label" style="font-weight: 500;">Name</label>
                            <input type="text" class="form-control shadow-none">
                        </div>
                        <div class="mt-3">
                            <label class="form-label" style="font-weight: 500;">Email</label>
                            <input type="email" class="form-control shadow-none">
                        </div>
                        <div class="mt-3">
                            <label class="form-label" style="font-weight: 500;">Subject</label>
                            <input type="text" class="form-control shadow-none">
                        </div>
                        <div class="mt-3">
                            <label class="form-label" style="font-weight: 500;">Message</label>
                            <textarea class="form-control shadow-none" rows="5" style="resize: none;"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary text-white fw-bold shadow-none mt-3">SEND</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- FOOTER LINK HERE -->
    <?php include 'req/footer.php' ?>

    <script src="js/script.js"></script>
</body>
</html>