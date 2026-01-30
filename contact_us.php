<?php
include('header.php');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patel Hotel - Contact Us</title>
    <?php require('links.php') ?>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

</head>

<body class="bg-light">



    <div class="my-5 px-4">
        <h2 class="fw-bold h-font text-center">Contact Us</h2>
        <hr>
        <!-- <div class="h-line text-center"> -->
            <p align="center">Contact us today , and get replied in 24 hours.
               </p>
        <!-- </div> -->
    </div>

    <div class="container">
     



    <div class="wrapper">
        <!-- header -->


        <section id="content">
            <div class="content-wrap">
                
                <div class="container">
                    <div class="row mt-3 mb-5" >
                        <div class="col-lg-4 mt-5">
                            <div class="row ml-5">
                                <div class="col-10">
                                    <h2 class="font-weight-bold"><i class="fas fa-map-pin"></i>&nbsp;&nbsp;Address</h2>
                                    <p class="ml-5">Patel Hotel <br>
                                    old railway station  <br>Jamnager , Gujarat, 361115</p>
                                </div>
                                <div class="w-100"></div>
                                <div class="col-10 mt-4">
                                    <h2 class="font-weight-bold"><i class="fas fa-phone-alt"></i>&nbsp;&nbsp;Phone</h2>
                                    <p class="ml-5">&nbsp;&nbsp;+91 9601406503</p>
                                </div>
                                <div class="w-100"></div>
                                <div class="col-10 mt-4">
                                    <h2 class="font-weight-bold"><i class="fas fa-envelope-open"></i>&nbsp;&nbsp;Email

                                    </h2>
                                    <p class="ml-5"><a href="mailto: Patelhotel@gmail.com" class="text-decoration-none text-dark">Patelhotel@gmail.com</a></p>
                                    

                                </div>
                            </div>
                        </div>
                        <div class="col-lg-8 mt-5">
                            <div class="col-lg-12 col-md-8  mb-lg-0  bg-white rounded">
                            <iframe class="w-100 rounded"
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d117977.44529659311!2d70.05841349999999!3d22.47433045!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3957154934c04597%3A0xe8b7dd81a49b75ca!2sJamnagar%2C%20Gujarat!5e0!3m2!1sen!2sin!4v1718280459200!5m2!1sen!2sin"
                        height="320" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section><!-- #content end -->

        <!-- footer -->
    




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