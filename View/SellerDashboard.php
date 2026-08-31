<?php

session_start();


if (!isset($_SESSION["logged_In"]) ||
    $_SESSION["role"] != "seller")
{
    header("Location: loginpage.php");

    exit;
}

?>

<!DOCTYPE html>

<html>

<head>

    <title>Seller Dashboard</title>

</head>

<body>

    <h1>Seller Dashboard</h1>


    <h2>
        Welcome,
        <?php echo htmlspecialchars($_SESSION["username"]); ?>
    </h2>


    <br>


    <a href="SellBike.php">

        <input type="button"
               value="SELL BIKE">

    </a>


    <br><br>


    <a href="SellingProducts.php">

        <input type="button"
               value="SELLING PRODUCTS">

    </a>


    <br><br>


    <a href="logout.php">

        <input type="button"
               value="LOGOUT">

    </a>

</body>

</html>