<?php
$type='';

if (isset($_POST['type'])) {
    $type = $_POST['simple'];
}
session_start();
if($_SESSION['email']==0){
    header("location:login.php");
}


include("connection.php");
if(isset($_POST['reservation']))
{
$name = $_POST['uname'];
$email = $_POST['uemail'];
$mobile = $_POST['mobileno'];
$roomtype=$_POST['roomtype'];
$bed = $_POST['bed'];
$noofroom = $_POST['noofroom'];
$meal = $_POST['meal'];
$check_in = $_POST['check_in'];
$check_out = $_POST['check_out'];
  


$qry = "INSERT INTO `reservation` ( `name`, `email`, `mobilenumber`, `room_type`, `bed`, `number_of_room`, `meal`, `check_in`, `check_out`) VALUES ( '$name', '$email', '$mobile', '$roomtype', '$bed', '$noofroom', '$meal', '$check_in', '$check_out')";
   $result = mysqli_query($conn, $qry);


}


?>



<!DOCTYPE html>
<!-- Coding By CodingNepal - codingnepalweb.com -->
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!----======== CSS ======== -->
    <!-- <link rel="stylesheet" href="style.css"> -->

    <!----===== Iconscout CSS ===== -->
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">

    <title>Responsive Regisration Form </title>
    <style>
    /* ===== Google Font Import - Poppins ===== */
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@200;300;400;500;600&display=swap');

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Poppins', sans-serif;
    }

    body {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background-image: url(images/bg.jpg);
        background-repeat: no-repeat;
    }

    .container {
        position: relative;
        max-width: 900px;
        width: 100%;
        border-radius: 6px;
        padding: 30px;
        margin: 0 15px;
        background-color: #fff;
        box-shadow: 0 5px 10px rgba(0, 0, 0, 0.1);
    }

    .container header {
        position: relative;
        font-size: 20px;
        font-weight: 600;
        color: #333;
    }

    .container header::before {
        content: "";
        position: absolute;
        left: 0;
        bottom: -2px;
        height: 3px;
        width: 27px;
        border-radius: 8px;
        background-color: #4070f4;
    }

    .container form {
        position: relative;
        margin-top: 16px;
        min-height: 490px;
        background-color: #fff;
        overflow: hidden;
    }

    .container form .form {
        position: absolute;
        background-color: #fff;
        transition: 0.3s ease;
    }

    .container form .form.second {
        opacity: 0;
        pointer-events: none;
        transform: translateX(100%);
    }

    form.secActive .form.second {
        opacity: 1;
        pointer-events: auto;
        transform: translateX(0);
    }

    form.secActive .form.first {
        opacity: 0;
        pointer-events: none;
        transform: translateX(-100%);
    }

    .container form .title {
        display: block;
        margin-bottom: 8px;
        font-size: 16px;
        font-weight: 500;
        margin: 6px 0;
        color: #333;
    }

    .container form .fields {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
    }

    form .fields .input-field {
        display: flex;
        width: calc(100% / 3 - 15px);
        flex-direction: column;
        margin: 4px 0;
    }

    .input-field label {
        font-size: 12px;
        font-weight: 500;
        color: #2e2e2e;
    }

    .input-field input,
    select {
        outline: none;
        font-size: 14px;
        font-weight: 400;
        color: #333;
        border-radius: 5px;
        border: 1px solid #aaa;
        padding: 0 15px;
        height: 42px;
        margin: 8px 0;
    }

    .input-field input :focus,
    .input-field select:focus {
        box-shadow: 0 3px 6px rgba(0, 0, 0, 0.13);
    }

    .input-field select,
    .input-field input[type="date"] {
        color: #707070;
    }

    .input-field input[type="date"]:valid {
        color: #333;
    }

    .container form button,
    .backBtn {
        display: flex;
        align-items: center;
        justify-content: center;
        height: 45px;
        max-width: 200px;
        width: 100%;
        border: none;
        outline: none;
        color: #fff;
        border-radius: 5px;
        margin: 25px 0;
        background-color: #4070f4;
        transition: all 0.3s linear;
        cursor: pointer;
    }

    .container form .btnText {
        font-size: 14px;
        font-weight: 400;
    }

    form button:hover {
        background-color: #265df2;
    }

    form button i,
    form .backBtn i {
        margin: 0 6px;
    }

    form .backBtn i {
        transform: rotate(180deg);
    }

    form .buttons {
        display: flex;
        align-items: center;
    }

    form .buttons button,
    .backBtn {
        margin-right: 14px;
    }

    @media (max-width: 750px) {
        .container form {
            overflow-y: scroll;
        }

        .container form::-webkit-scrollbar {
            display: none;
        }

        form .fields .input-field {
            width: calc(100% / 2 - 15px);
        }
    }

    @media (max-width: 550px) {
        form .fields .input-field {
            width: 100%;
        }
    }
    </style>
</head>

<body>
    <div class="container">
        <header><img src="images/logomain.png" alt="" height="70px"> RESERVATION FORM</header>

        <form method="post">
            <div class="form first">
                <div class="details personal">
                    <span class="title">Personal Details</span>

                    <div class="fields">
                        <div class="input-field">
                            <label>Full Name</label>
                            <input type="text" placeholder="Enter your name" name="uname" required>
                        </div>


                        <div class="input-field">
                            <label>Email</label>
                            <input type="text" placeholder="Enter your email" name="uemail" required>
                        </div>

                        <div class="input-field">
                            <label>Mobile Number</label>
                            <input type="text" placeholder="Enter mobile number" name="mobileno"   pattern="[0-9]{10}" title="Please enter a 10-digit mobile number"  required >
                        </div>


                    </div>
                </div>

                <div class="details ID">
                    <span class="title">Reservation Details</span>

                    <div class="fields">
                        <!-- <div class="input-field">
                            <label>Room Type</label>
                            <select name="roomtype" class="selectinput">
                                <option value selected>Type Of Room</option>
                                <option value="Simple Room">SIMPLE ROOM</option>
                                <option value="Deluxe Room">DELUXE ROOM</option>
                                <option value="Super Room">SUPER ROOM</option>

                            </select>

                        </div> -->

                        
                        <div class="input-field">
                            <label>Room Type</label>
                            <input type="text"  placeholder="<?php echo $type; ?>" disabled>

                            <input type="hidden" name="roomtype" value="<?php echo $type; ?>">
                        </div>


                        <div class="input-field">
                            <label>Bed </label>
                            <select name="bed" class="selectinput">
                                <option value selected>Bedding Type</option>
                                <option value="Single">Single</option>
                                <option value="Double">Double</option>
                                <option value="Triple">Triple</option>
                                <option value="Quad">Quad</option>
                                <option value="None">None</option>
                            </select>

                        </div>

                        <div class="input-field">
                            <label>Number of Room</label>
                            <select name="noofroom" class="selectinput">
                                <option value selected>No of Room</option>
                                <option value="1">1</option>
                                <option value="1">2</option>
                                <option value="1">3</option>
                            </select>

                        </div>

                        <div class="input-field">
                            <label>Meal</label>
                            <select name="meal" class="selectinput">
                                <option value selected>Meal</option>
                                <option value="Room only">Room only</option>
                                <option value="Breakfast">Breakfast</option>
                                <option value="Half Board">Half Board</option>
                                <option value="Full Board">Full Board</option>
                            </select>
                        </div>




                        <div class="input-field">
                            <label>Check-In</label>
                            <input type="date" placeholder="Enter your issued date" name="check_in" required>
                        </div>

                        <div class="input-field">
                            <label>Check-Out</label>
                            <input type="date" placeholder="Enter expiry date" name="check_out" required>
                        </div>
                    </div>
                    <button type="submit" name="reservation">Reservation </button>
                </div>
            </div>
        </form>
    </div>

    <script src="script.js"></script>
   


</body>

</html>