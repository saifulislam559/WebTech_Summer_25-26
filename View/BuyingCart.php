<?php

session_start();


if (!isset($_SESSION["logged_In"]) ||
    $_SESSION["role"] != "customer")
{
    header("Location: loginpage.php");
    exit;
}


include "../Model/db.php";



$customer_id = $_SESSION["user_id"];




// GET CART DATA


$sql = "SELECT 

        cart.id AS cart_id,

        cart.quantity AS cart_quantity,

        bikes.name,

        bikes.brand,

        bikes.model,

        bikes.price,

        bikes.image,

        bikes.description


        FROM cart


        INNER JOIN bikes


        ON cart.bike_id = bikes.id


        WHERE cart.customer_id=?";



$stmt = $conn->prepare($sql);



$stmt->bind_param(
    "i",
    $customer_id
);



$stmt->execute();



$result = $stmt->get_result();



?>



<!DOCTYPE html>

<html>


<head>


<title>

My Buying Cart

</title>


<link rel="stylesheet" href="../Assets/css/style.css">



<style>


.cart-container{


background:white;

padding:30px;

border-radius:20px;

box-shadow:0 5px 20px rgba(0,0,0,0.1);


}



.cart-item{


display:flex;

align-items:center;

justify-content:space-between;

border-bottom:1px solid #ddd;

padding:20px 0;


}



.cart-item img{


width:150px;

height:110px;

object-fit:cover;

border-radius:12px;


}



.cart-info{


flex:1;

margin-left:25px;


}



.cart-info h2{


margin-bottom:10px;


}



.price{


color:#16a34a;

font-size:20px;

font-weight:bold;


}



.subtotal{


font-size:18px;

font-weight:bold;


}



.remove-btn{


background:#dc2626;

color:white;

padding:10px 18px;

border-radius:8px;

text-decoration:none;


}



.remove-btn:hover{


background:#991b1b;


}



.total-box{


text-align:right;

margin-top:30px;


}



.total-box h2{


font-size:28px;


}



.buy-btn{


background:#16a34a;

color:white;

padding:14px 30px;

border-radius:10px;

text-decoration:none;

font-size:18px;


}



</style>



</head>



<body>




<header class="header">


<div class="logo">

🚲 BikeZone

</div>



<div class="nav">


<a href="CustomerDashboard.php">

Home

</a>


<a href="BuyingCart.php">

Cart

</a>


<a href="logout.php">

Logout

</a>



</div>


</header>







<div class="container">



<div class="cart-container">



<h1>

My Buying Cart

</h1>



<br>



<?php


$total = 0;



if($result->num_rows > 0)

{


while($bike=$result->fetch_assoc())

{


$subtotal = $bike["price"] * $bike["cart_quantity"];


$total += $subtotal;



?>



<div class="cart-item">



<img src="<?php echo htmlspecialchars($bike["image"]); ?>">





<div class="cart-info">


<h2>

<?php

echo htmlspecialchars($bike["name"]);

?>

</h2>




<p>

Brand:

<?php

echo htmlspecialchars($bike["brand"]);

?>

</p>



<p>

Model:

<?php

echo htmlspecialchars($bike["model"]);

?>

</p>



<p>

Price per Bike:

<span class="price">

৳<?php echo number_format($bike["price"]); ?>

</span>

</p>




<p>

Quantity:

<?php

echo $bike["cart_quantity"];

?>

</p>




<p class="subtotal">

Subtotal:

৳<?php echo number_format($subtotal); ?>


</p>



</div>




<a class="remove-btn"

href="../Controller/delete.php?action=cart&id=<?php echo $bike["cart_id"]; ?>"


onclick="return confirm('Remove this bike from cart?');">


Remove


</a>



</div>



<?php


}


?>



<div class="total-box">


<h2>

Total:

৳<?php echo number_format($total); ?>


</h2>



<br>



<a class="buy-btn"

href="../Controller/buyNow.php">


Buy Now


</a>


</div>



<?php


}

else

{


?>



<h2>

Your Cart is Empty

</h2>



<br>



<a class="btn"

href="CustomerDashboard.php">


Continue Shopping


</a>



<?php


}


?>



</div>


</div>







<footer class="footer">


© 2026 BikeZone | Customer Panel


</footer>




</body>


</html>