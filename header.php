<?php
session_start(); // Start the session
$is_logged_in = isset($_SESSION['user_id']); // Check if the user is logged in
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <?php include("links.php"); ?>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-white px-lg-3 py-lg-2 shadow-sm sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand me-5 fw-bold fs-3 h-font" href="home.php"><img src="images/logomain.png" alt="" height="50px"></a>
            <button class="navbar-toggler shadow-none" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                    aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active me-2" aria-current="page" href="home.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link me-2" href="rooms.php">Rooms</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link me-2" href="fecilites.php">Facilities</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link me-2" href="contact_us.php">Contact us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="about_us.php">About us</a>
                    </li>
                </ul>
                <div class="d-flex" id="logout">
                    <?php if ($is_logged_in): ?>
                        <form action="logout.php" method="post">
                            <button type="submit" class="btn btn-sm btn-outline-dark shadow-none p-2">LOG OUT</button>
                        </form>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-sm btn-outline-dark shadow-none p-2">LOG IN</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>
</body>
</html>
