<?php
include('header.php');

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patel Hotel-Rooms</title>
    <?php require('links.php'); ?>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Merienda:wght@300..900&display=swap" rel="stylesheet">

    <style>
        #img {
            height: 200px;
            width: 350px;
        }
    </style>

</head>

<body>


    <h2 class="mt-5 pt-4 mb-4 text-center fw-bold h-font">OUR ROOMS</h2>
    <div class="container">
        <div class="row">



            <?php
            // session_start();
            include "./connection.php";

            $sql = "SELECT * FROM roomdetails";
            $qry = mysqli_query($conn, $sql);

            while ($data = mysqli_fetch_array($qry)) {


            ?>
                <div class="col-lg-4 col-md-6 mt-3">
                    <div class="card border-0 shadow" style="max-width: 350px; margin: auto;">
                        <form action="reservation.php" method="post">
                            <img src="./img/<?php echo $data['images']; ?>" class="card-img-top" alt="..." id="img">
                            <div class="card-body">
                                <h5><?php echo $data['roomtype']; ?></h5>
                                <h6>₹<?php echo $data['price']; ?></h6>
                                <div class="features mb-4">
                                    <h6 class="mb-1">Features</h6>
                                    <span class="badge text-bg-light text-dark mb-3 text-wrap lh-base">
                                        <?php echo $data['bedroom'];  ?>&nbsp; Bedroom
                                    </span>
                                    <span class="badge text-bg-light text-dark mb-3 text-wrap lh-base">
                                        <?php echo $data['bathroom'];  ?>&nbsp;Bathroom

                                    </span>
                                    <span class="badge text-bg-light text-dark mb-3 text-wrap lh-base">
                                        <?php echo $data['balcony'];  ?>&nbsp;Balcony

                                    </span>
                                    <span class="badge text-bg-light text-dark mb-3 text-wrap lh-base">
                                        <?php echo $data['sofa'];  ?>&nbsp;Sofa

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

                                <input type="hidden" name="simple" value="<?php echo $data['roomtype']; ?>">


                                <div class="d-flex justify-content-evenly mb-2">
                                    <button class="btn btn-sm text-white custom-bg shadow-none" type="submit" name="type"> Book Now</button>
                                    <a href="#" class="btn btn-sm btn-outline-dark shadow-none">More Details</a>

                                </div>





                            </div>

                        </form>
                    </div>
                </div>
            <?php
            }

            ?>






        </div>
    </div>

    <?php require('footer.php'); ?>

</body>

</html>