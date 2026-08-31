<?php

session_start();


if (!isset($_SESSION["logged_In"]) ||
    $_SESSION["role"] != "customer")
{
    header("Location: loginpage.php");
    exit;
}


include "../Model/db.php";



// GET BIKE ID

if(!isset($_GET["id"]))
{
    echo "Bike not found";
    exit;
}


$bike_id = $_GET["id"];



// GET BIKE DETAILS


$sql = "SELECT bikes.*,
               users.username AS seller

        FROM bikes

        INNER JOIN users

        ON bikes.seller_id = users.id

        WHERE bikes.id = ?";



$stmt = $conn->prepare($sql);


$stmt->bind_param(
    "i",
    $bike_id
);


$stmt->execute();


$result = $stmt->get_result();



if($result->num_rows == 0)
{
    echo "Bike not found";
    exit;
}



$bike = $result->fetch_assoc();


?>


<!DOCTYPE html>

<html>

<head>

<title>Bike Details</title>

</head>


<body>


<h1>Bike Details</h1>



<img 

src="<?php echo $bike["image"]; ?>"

width="300"

height="250"

>



<h2>

<?php echo htmlspecialchars($bike["name"]); ?>

</h2>



<p>

<b>Brand:</b>

<?php echo htmlspecialchars($bike["brand"]); ?>

</p>



<p>

<b>Model:</b>

<?php echo htmlspecialchars($bike["model"]); ?>

</p>



<p>

<b>Price:</b>

<?php echo htmlspecialchars($bike["price"]); ?>

</p>



<p>

<b>Available Quantity:</b>

<?php echo htmlspecialchars($bike["quantity"]); ?>

</p>



<p>

<b>Description:</b>

<?php echo htmlspecialchars($bike["description"]); ?>

</p>



<p>

<b>Seller:</b>

<?php echo htmlspecialchars($bike["seller"]); ?>

</p>



<br>



<form method="POST"
action="../Controller/addToCart.php">


<input type="hidden"
name="bike_id"
value="<?php echo $bike["id"]; ?>">



<label>

Select Quantity:

</label>



<input type="number"

name="quantity"

value="1"

min="1"

max="<?php echo $bike["quantity"]; ?>">



<br><br>



<input type="submit"

value="Add To Buying Cart">


</form>



<br><br>


<a href="CustomerDashboard.php">

<input type="button"

value="Back">

</a>



</body>


</html>