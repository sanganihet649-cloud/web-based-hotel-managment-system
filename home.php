<?php
 include('header.php');

 

 
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patel Hotel - Home</title>

    <?php include("links.php"); ?>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Merienda:wght@300..900&display=swap" rel="stylesheet">


    <style>
    .availibility-form {
        margin-top: -50px;
        z-index: 2;
        position: relative;
    }

    @media screen and (max-width: 575px) {
        availibility-form {
            margin-top: 25px;
            padding: 0 35px;
        }
    }
    </style>
</head>

<body class="bg-light">


    <!--carousel-->
    <div class="container-fluid ox-lg-4 mt-4">
        <div class="swiper swiper-container">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <img src="images/1.jpeg" class="w-100 d-block" height="390px" />
                </div>
                <div class="swiper-slide">
                    <img src="images/2.jpeg" class="w-100 d-block" height="390px" />
                </div>
                <div class="swiper-slide">
                    <img src="images/3.jpeg" class="w-100 d-block" height="390px" />
                </div>
                <div class="swiper-slide">
                    <img src="images/5.jpeg" class="w-100 d-block" height="390px" />
                </div>

                <div class="swiper-slide">
                    <img src="images/6.jpeg" class="w-100 d-block" height="390px" />
                </div>
                <div class="swiper-slide">
                    <img src="images/7.jpg" class="w-100 d-block" height="390px" />
                </div>
            </div>
        </div>

    </div>



    <!--Our Rooms-->
    <h2 class="mt-5 pt-4 mb-4 text-center fw-bold h-font">OUR ROOMS</h2>
    <div class="container">
        <div class="row">
            <div class="col-lg-4 col-md-6">
                <div class="card border-0 shadow" style="max-width: 350px; margin: auto;">
                    <form action="reservation.php" method="post">

                        <img src="images/room-1.jpeg" class="card-img-top" alt="...">
                        <div class="card-body">
                            <h5>Simple Room</h5>
                            <h6>₹800 Per Night</h6>
                            <div class="features mb-4">
                                <h6 class="mb-1">Features</h6>
                                <span class="badge text-bg-light text-dark mb-3 text-wrap lh-base">
                                    2 Bedrooms
                                </span>
                                <span class="badge text-bg-light text-dark mb-3 text-wrap lh-base">
                                    1 Bathroom
                                </span>
                                <span class="badge text-bg-light text-dark mb-3 text-wrap lh-base">
                                    1 Balcony
                                </span>
                                <span class="badge text-bg-light text-dark mb-3 text-wrap lh-base">
                                    3 Sofa
                                </span>
                            </div>

                            <div class="facilities mb-4">
                                <h6 class="mb-1">Facilities</h6>
                                <span class="badge text-bg-light text-dark mb-3 text-wrap lh-base">
                                    Wi-fi
                                </span>
                                <span class="badge text-bg-light text-dark mb-3 text-wrap lh-base">
                                    Television
                                </span>
                                <span class="badge text-bg-light text-dark mb-3 text-wrap lh-base">
                                    AC
                                </span>
                                <span class="badge text-bg-light text-dark mb-3 text-wrap lh-base">
                                    Room Heater
                                </span>
                            </div>
                            <input type="hidden" name="simple" value="Simple Room">


                            <div class="d-flex justify-content-evenly mb-2">
                                <button class="btn btn-sm text-white custom-bg shadow-none" type="submit" name="type">
                                    Book Now</button>

                                <a href="rooms.php" class="btn btn-sm btn-outline-dark shadow-none">More Details</a>

                            </div>





                        </div>
                    </form>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="card border-0 shadow" style="max-width: 350px; margin: auto;">
                    <form action="reservation.php" method="post">

                        <img src="images/room-2.jpg" class="card-img-top" alt="...">
                        <div class="card-body">
                            <h5>Delux Room</h5>
                            <h6>₹1200 Per Night</h6>
                            <div class="features mb-4">
                                <h6 class="mb-1">Features</h6>
                                <span class="badge text-bg-light text-dark mb-3 text-wrap lh-base">
                                    2 Bedrooms
                                </span>
                                <span class="badge text-bg-light text-dark mb-3 text-wrap lh-base">
                                    1 Bathroom
                                </span>
                                <span class="badge text-bg-light text-dark mb-3 text-wrap lh-base">
                                    1 Balcony
                                </span>
                                <span class="badge text-bg-light text-dark mb-3 text-wrap lh-base">
                                    3 Sofa
                                </span>
                            </div>

                            <div class="facilities mb-4">
                                <h6 class="mb-1">Facilities</h6>
                                <span class="badge text-bg-light text-dark mb-3 text-wrap lh-base">
                                    Wi-fi
                                </span>
                                <span class="badge text-bg-light text-dark mb-3 text-wrap lh-base">
                                    Television
                                </span>
                                <span class="badge text-bg-light text-dark mb-3 text-wrap lh-base">
                                    AC
                                </span>
                                <span class="badge text-bg-light text-dark mb-3 text-wrap lh-base">
                                    Room Heater
                                </span>
                            </div>

                            <input type="hidden" name="simple" value="Deluxe Room">


                            <div class="d-flex justify-content-evenly mb-2">
                                <button class="btn btn-sm text-white custom-bg shadow-none" type="submit" name="type">
                                    Book Now</button>
                                <a href="#" class="btn btn-sm btn-outline-dark shadow-none">More Details</a>

                            </div>





                        </div>
                    </form>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="card border-0 shadow" style="max-width: 350px; margin: auto;">
                    <form action="reservation.php" method="post">

                        <img src="images/room-3.jpeg" class="card-img-top" alt="...">
                        <div class="card-body">
                            <h5>Super Room</h5>
                            <h6>₹2000 Per Night</h6>
                            <div class="features mb-4">
                                <h6 class="mb-1">Features</h6>
                                <span class="badge text-bg-light text-dark mb-3 text-wrap lh-base">
                                    2 Bedrooms
                                </span>
                                <span class="badge text-bg-light text-dark mb-3 text-wrap lh-base">
                                    1 Bathroom
                                </span>
                                <span class="badge text-bg-light text-dark mb-3 text-wrap lh-base">
                                    1 Balcony
                                </span>
                                <span class="badge text-bg-light text-dark mb-3 text-wrap lh-base">
                                    3 Sofa
                                </span>
                            </div>

                            <div class="facilities mb-4">
                                <h6 class="mb-1">Facilities</h6>
                                <span class="badge text-bg-light text-dark mb-3 text-wrap lh-base">
                                    Wi-fi
                                </span>
                                <span class="badge text-bg-light text-dark mb-3 text-wrap lh-base">
                                    Television
                                </span>
                                <span class="badge text-bg-light text-dark mb-3 text-wrap lh-base">
                                    AC
                                </span>
                                <span class="badge text-bg-light text-dark mb-3 text-wrap lh-base">
                                    Room Heater
                                </span>
                            </div>
                            <input type="hidden" name="simple" value="Super Room">



                            <div class="d-flex justify-content-evenly mb-2">
                                <button class="btn btn-sm text-white custom-bg shadow-none" type="submit" name="type">
                                    Book Now</button>
                                <a href="#" class="btn btn-sm btn-outline-dark shadow-none">More Details</a>

                            </div>





                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>


    <!--OUR FACILITIES-->
    <h2 class="mt-5 pt-4 mb-4 text-center fw-bold h-font">OUR FACILITIES</h2>
    <div class="container">
        <div class="row justify-content-evenly px-lg-0 px-md-0 px-5">
            <div class="col-lg-2 col-md-2 text-center bg-white rounded shadow py-4 my-3">
                <img src="images/wifi.jpg" width="80px">
                <h5 class="mt-5"> Wi-fi</h5>
            </div>
            <div class="col-lg-2 col-md-2 text-center bg-white rounded shadow py-4 my-3">
                <img src="images/tv.png" width="80px">
                <h5 class="mt-5"> TV</h5>
            </div>
            <div class="col-lg-2 col-md-2 text-center bg-white rounded shadow py-4 my-3">
                <img src="images/swimming.png" width="80px">
                <h5 class="mt-5"> Swimming Pool</h5>
            </div>
            <div class="col-lg-2 col-md-2 text-center bg-white rounded shadow py-4 my-3">
                <img src="images/router.png" width="80px">
                <h5 class="mt-5"> Router</h5>
            </div>
            <div class="col-lg-2 col-md-2 text-center bg-white rounded shadow py-4 my-3">
                <img src="images/fridge.png" width="80px">
                <h5 class="mt-5"> Frizzer</h5>
            </div>

            <div class="col-lg-12 text-center mt-5">
                <a href="fecilites.php" class="btn btn-sm btn-outline-dark rounded-0 fw-bold shadow-none">More
                    Facilities >>></a>
            </div>
        </div>
    </div>
    </div>


    <!--Testimonials-->
    <h2 class="mt-5 pt-4 mb-4 text-center fw-bold h-font">TESTIMONIALS</h2>
    <div class="container">
        <div class="swiper swiper-testimonials">
            <div class="swiper-wrapper mb-5">
                <div class="swiper-slide bg-white p-4">
                    <div class="profile d-flex align-items-center mb-3">
                        <img src="images/star.png" width="30px">
                        <h6 class="m-0 ms-2">Random Urls</h6>
                    </div>
                    <div>
                        Lorem ipsum dolor, sit amet consectetur adipisicing elit. Voluptatibus excepturi ad nobis labore
                        ea totam recusandae eum minus. Quia, error.
                    </div>
                    <div class="rating">
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-fill text-warning"></i>
                    </div>
                </div>

                <div class="swiper-slide bg-white p-4">
                    <div class="profile d-flex align-items-center p-0">
                        <img src="images/star.png" width="30px">
                        <h6 class="m-0 ms-2">Random Urls</h6>
                    </div>
                    <div>
                        Lorem ipsum dolor, sit amet consectetur adipisicing elit. Voluptatibus excepturi ad nobis labore
                        ea totam recusandae eum minus. Quia, error.
                    </div>
                    <div class="rating">
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-fill text-warning"></i>
                    </div>
                </div>

                <div class="swiper-slide bg-white p-4">
                    <div class="profile d-flex align-items-center p-4">
                        <img src="images/star.png" width="30px">
                        <h6 class="m-0 ms-2">Random Urls</h6>
                    </div>
                    <div>
                        Lorem ipsum dolor, sit amet consectetur adipisicing elit. Voluptatibus excepturi ad nobis labore
                        ea totam recusandae eum minus. Quia, error.
                    </div>
                    <div class="rating">
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-fill text-warning"></i>
                    </div>
                </div>
                <div class="swiper-pagination"></div>
            </div>
        </div>

        <!--Reach us-->
        <h2 class="mt-5 pt-4 mb-4 text-center fw-bold h-font">Reach Us</h2>
        <div class="container">
            <div class="row">
                <div class="col-lg-8 col-md-8 p-4 mb-lg-0 mb-3 bg-white rounded">
                    <iframe class="w-100 rounded"
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d117977.44529659311!2d70.05841349999999!3d22.47433045!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3957154934c04597%3A0xe8b7dd81a49b75ca!2sJamnagar%2C%20Gujarat!5e0!3m2!1sen!2sin!4v1718280459200!5m2!1sen!2sin"
                        height="320" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
                <div class="col-lg-4 col-md-4">
                    <div class="bg-white p-4 rounded mb-4">
                        <h5>Call Us</h5>
                        <a href="tel:+916355080380" class="d-inline-block mb-2 text-decoration-none text-dark"> <i
                                class="bi bi-telephone-fill"></i>+91 9601406503</a><br>
                        <a href="tel:+919714251625" class="d-inline-block mb-2 text-decoration-none text-dark"> <i
                                class="bi bi-telephone-fill"></i>+91 9429806503</a>
                    </div>

                    <div class="bg-white p-4 rounded mb-4">
                        <h5>Follow Us</h5>
                        <a href="#" class="d-inline-block mb-3 text-decoration-none"> <span
                                class="bedge bg-light text-dark fs-6 p-2"><i class="bi bi-twitter-x"></i></span></a> :
                        <a href="tel:+916355080380" class="d-inline-block mb-2 text-decoration-none text-dark"> Patel_Hotel
                        </a><br>


                        <a href="#" class="d-inline-block mb-3 text-decoration-none"> <span
                                class="bedge bg-light text-dark fs-6 p-2"><i class="bi bi-instagram"></i></span></a> :
                        <a href="tel:+916355080380" class="d-inline-block mb-2 text-decoration-none text-dark"> </i>
                            Patel_Hotel</a><br>


                        <a href="#" class="d-inline-block mb-3 text-decoration-none"> <span
                                class="bedge bg-light text-dark fs-6 p-2"><i class="bi bi-facebook"></i></span> : <a
                                href="tel:+916355080380" class="d-inline-block mb-2 text-decoration-none text-dark"> Patel Hotel</a><br>




                    </div>
                </div>
            </div>
        </div>
    </div>

    <!--footer-->
    <?php require('footer.php') ?>





    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
    var swiper = new Swiper(".swiper-container", {
        spaceBetween: 30,
        effect: "fade",
        loop: true,
        autoplay: {
            delay: 2500,
            disableOnInteraction: false,
        }
    });

    var swiper = new Swiper(".swiper-testimonials", {
        effect: "coverflow",
        grabCursor: true,
        centeredSlides: true,
        slidesPerView: "auto",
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
    });
    </script>




</body>

</html>