// Carousel / Image Slider JS Start

var swiper = new Swiper(".swiper-container", {
    spaceBetween: 30,
    effect: "fade",
    loop:true,
    autoplay: {
        delay: 3500,
        disableOnInteraction:false,
    }
    });

    // Carousel / Image Slider JS END


    // TESTIMONIAL SWIPER START HERE
    var swiper = new Swiper(".swiper-testimonials", {
        effect: "coverflow",
        grabCursor: true,
        centeredSlides: true,
        slidesPerView: "3",
        loop: true,
        coverflowEffect: {
        rotate: 50,
        stretch: 0,
        depth: 100,
        modifier: 1,
        slideShadows: false,
        },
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
                slidesPerView: "2",
            },
            1024: {
                slidesPerView: "3",
            },
        }
    });

        // TESTIMONIAL SWIPER END HERE

    // TEXT COPY DISABLE 

        // Disable Right Click
        // document.addEventListener("contextmenu", function (e) {
        // e.preventDefault();
        // });

        // // Disable Text Copying
        // document.addEventListener("copy", function (e) {
        // e.preventDefault();
        // alert("Copying text is disabled on this website.");
        // });

        // // Disable Cut, Paste, and Select Text
        // document.addEventListener("cut", function (e) {
        // e.preventDefault();
        // });

        // // Disable Developer Shortcuts (Ctrl+U, Ctrl+C, Ctrl+X, Ctrl+V, F12)
        // document.addEventListener("keydown", function (e) {
        // if (
        //     e.ctrlKey &&
        //     (e.key === "u" || e.key === "c" || e.key === "x" || e.key === "v" || e.key === "s")
        // ) {
        //     e.preventDefault();
        // }
        // if (e.keyCode === 123) {
        //     // Disable F12 (Developer Tools)
        //     e.preventDefault();
        // }
        // });


        
