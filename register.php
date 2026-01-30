<?php
include("connection.php");
if(isset($_POST['register']))
{
$name = $_POST['uname'];
$email = $_POST['uemail'];
$password = $_POST['upass'];
$re_password = $_POST['urepass'];

$result=mysqli_query($conn,"SELECT * FROM `register` WHERE email='$email'");
$res=mysqli_num_rows($result);

if($res!=1){
  if($password==$re_password){
    $qry = "INSERT INTO `register` (`username`, `email`, `password`) VALUES ('$name','$email','$password')";
    $add=mysqli_query($conn,$qry);
    header("location:login.php");

  }else{
    echo"<script> alert('password not matched');
    window.location.href='register.php';
    </script>";
    

  }
  

}else{
    echo"<script> alert('email already register'); 
    window.location.href='register.php';
    </script>";
}

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/login.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <!-- sweet alert -->
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <!-- aos animation -->
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <!-- loading bar -->
    <script src="https://cdn.jsdelivr.net/npm/pace-js@latest/pace.min.js"></script>
    <link rel="stylesheet" href="./css/flash.css">
    <title>Patel Hotel</title>

</head>
<body>
                <!--  carousel -->
    <section id="carouselExampleControls" class="carousel slide carousel_section" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img class="carousel-image" src="./images/hotel1.jpg">
            </div>
            <div class="carousel-item">
                <img class="carousel-image" src="./images/hotel2.jpg">
            </div>
            <div class="carousel-item">
                <img class="carousel-image" src="./images/hotel3.jpg">
            </div>
            <div class="carousel-item">
                <img class="carousel-image" src="./images/hotel4.jpg">
            </div>
        </div>
    </section>

    <!-- main section -->
    <section id="auth_section">

        <div class="mt-4">
            <h2 class="text-uppercase text-center"><img src="images/logomain.png" alt="" height="95px"></h2>
        </div>

        <div class="auth_container mt-0">
            <!--============ login =============-->

            <div id="Log_in">
                <h2 class="mt-4">Sign Up</h2>
              
                <form class="user_login authsection active mt-3" id="userlogin" action="" method="POST">

                    <div class="form-floating">
                        <input typuser_logine="text" class="form-control" name="uname" placeholder=" ">
                        <label for="Email">Username</label>
                    </div>
                    <div class="form-floating">
                        <input typuser_logine="email" class="form-control" name="uemail" placeholder=" ">
                        <label for="Email">Email</label>
                    </div>
                    <div class="form-floating">
                        <input type="password" class="form-control" name="upass" placeholder=" ">
                        <label for="Password">Password</label>
                    </div>

                    <div class="form-floating">
                        <input type="password" class="form-control" name="urepass" placeholder=" ">
                        <label>Confirm Password</label>
                    </div>
                    <button name="register" class="auth_btn">Sign Up</button>

                    <div class="footer_line">
                        <h6>You have an account? <a href="login.php" class="text-decoration-none" >Log in</a></h6>
                    </div>
                </form>
                
                
                
            </div>

            </div>
    </section>

</body>

  
<script src="./javascript/index.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

<!-- aos animation-->
<script src="https://unpkg.com/aos@next/dist/aos.js"></script>
<script>
    AOS.init();
</script>
</html>