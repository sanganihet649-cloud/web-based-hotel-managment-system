<?php
include('header.php');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patel Hotel - Facilities</title>
    <?php require('links.php') ?>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    
    <style>
    .pop:hover {
        border-top-color: rgb(57, 224, 224) !important;
        transform: scale(1.03);
        transition: all 0.3s;
    }
    </style>
</head>

<body class="bg-light">



    <div class="my-5 px-4">
        <h2 class="fw-bold h-font text-center">OUR FACILITIES</h2>
        <hr>
        <!-- <div class="h-line text-center">
            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Tenetur qui repellat corrupti <br> officiis
                obcaecati temporibus fugiat iure at voluptatum sit.</p>
        </div> -->
    </div>

    <div class="container">
        <div class="row">
            <div class="col-lg-4 col-md-6  mb-5 px-4">
                <div class="bg-white rounded shadow p-4 border-top border-4 border-dark pop">
                    <div class="d-flex align-iteams-center mb-2">
                        <img src="images/wifi.jpg" alt="" width="40px">
                        <h5 class="m-0 ms-3 mt-2"> Wi-fi </h5>
                    </div>

                    <p>The entire Hotel is Wi-fi enabled with high speed internet connection to allow the customer to access the internet no-matter wherever they are. The coverage is not just limited to the rooms, instead it extends to all the facilities within the Hotel.
                    </p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 mb-5 px-4">
                <div class="bg-white rounded shadow p-4 border-top border-4 border-dark pop">
                    <div class="d-flex align-iteams-center mb-2">
                        <img src="images/router.png" alt="" width="40px">
                        <h5 class="m-0 ms-3 mt-2"> Router </h5>
                    </div>

                    <p> A router is a device that connects two or more packet-switched networks or subnetworks. It serves two primary functions: managing traffic between these networks by forwarding data packets to their intended IP addresses, and allowing multiple devices to use the same Internet connection.
                    </p>
                </div>
            </div>


            <div class="col-lg-4 col-md-6 mb-5 px-4">
                <div class="bg-white rounded shadow p-4 border-top border-4 border-dark pop">
                    <div class="d-flex align-iteams-center mb-2">
                        <img src="images/fridge.png" alt="" width="40px">
                        <h5 class="m-0 ms-3 mt-2"> Fridge </h5>
                    </div>

                    <p> There’s nothing better than a nice cold drink on a hot day. But without a properly operating refrigerator, you could end up with an unappealing, lukewarm beverage; not exactly what you had in mind.
                    </p>
                </div>
            </div>


            <div class="col-lg-4 col-md-6 mb-5 px-4">
                <div class="bg-white rounded shadow p-4 border-top border-4 border-dark pop">
                    <div class="d-flex align-iteams-center mb-2">
                        <img src="images/tv.png" alt="" width="40px">
                        <h5 class="m-0 ms-3 mt-2"> TV </h5>
                    </div>

                    <p> Free services: Local channels, satellite, or cable programming 
Interactive services: Video on demand, movies, music, and other paid services 


                    </p>
                </div>
            </div>


            <div class="col-lg-4 col-md-6 mb-5 px-4">
                <div class="bg-white rounded shadow p-4 border-top border-4 border-dark pop">
                    <div class="d-flex align-iteams-center mb-2">
                        <img src="images/food.png" alt="" width="40px">
                        <h5 class="m-0 ms-3 mt-2"> Food </h5>
                    </div>

                    <p> A hotel's food and beverage facilities are a significant part of the hotel experience, and can include restaurants, bars, and room service:
                    </p>
                </div>
            </div>


            <div class="col-lg-4 col-md-6 mb-5 px-4">
                <div class="bg-white rounded shadow p-4 border-top border-4 border-dark pop">
                    <div class="d-flex align-iteams-center mb-2">
                        <img src="images/swimming.png" alt="" width="40px">
                        <h5 class="m-0 ms-3 mt-2"> Swimming </h5>
                    </div>

                    <p>Hotel swimming pools can be a key attraction for guests, and can offer many benefits to the hotel: 
                        Guest experience: Swimming pools can enhance the guest experience by providing a place to relax and unwind
                    </p>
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