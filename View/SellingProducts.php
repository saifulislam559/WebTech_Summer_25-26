<?php

session_start();


// SELLER SECURITY

if (!isset($_SESSION["logged_In"]) ||
    $_SESSION["role"] != "seller")
{
    header("Location: loginpage.php");
    exit;
}


include "../Model/db.php";



$seller_id = $_SESSION["user_id"];



// GET SELLER PRODUCTS


$sql = "SELECT *

        FROM bikes

        WHERE seller_id=?

        ORDER BY id DESC";



$stmt = $conn->prepare($sql);


$stmt->bind_param(
    "i",
    $seller_id
);



$stmt->execute();



$result = $stmt->get_result();



?>


<!DOCTYPE html>

<html>


<head>


<title>My Selling Products</title>


<link rel="stylesheet" href="../Assets/css/style.css">



<style>


.product-img{

width:120px;

height:90px;

object-fit:cover;

border-radius:10px;

}



.price{

font-weight:bold;

color:#16a34a;

}



.delete-btn{

background:#dc2626;

color:white;

padding:8px 15px;

border-radius:8px;

text-decoration:none;

}



.delete-btn:hover{

background:#991b1b;

}



</style>



</head>




<body>




<header class="header">


<div class="logo">

🚲 BikeZone Seller

</div>




<div class="nav">


<a href="SellerDashboard.php">

Dashboard

</a>



<a href="SellBike.php">

Add Bike

</a>



<a href="logout.php">

Logout

</a>



</div>



</header>







<div class="container">



<div class="card">



<h1>

My Selling Products

</h1>



<br>





<div class="table-box">



<table>



<tr>


<th>ID</th>

<th>Image</th>

<th>Bike Name</th>

<th>Brand</th>

<th>Model</th>

<th>Price</th>

<th>Quantity</th>

<th>Description</th>

<th>Action</th>


</tr>




<?php


if($result->num_rows > 0)

{


while($bike=$result->fetch_assoc())

{


?>



<tr>




<td>

<?php echo $bike["id"]; ?>

</td>





<td>


<img

class="product-img"

src="<?php echo htmlspecialchars($bike["image"]); ?>">



</td>





<td>

<?php

echo htmlspecialchars($bike["name"]);

?>

</td>





<td>

<?php

echo htmlspecialchars($bike["brand"]);

?>

</td>





<td>

<?php

echo htmlspecialchars($bike["model"]);

?>

</td>





<td class="price">

৳

<?php

echo number_format($bike["price"]);

?>

</td>





<td>

<?php

echo $bike["quantity"];

?>

</td>





<td>

<?php

echo htmlspecialchars($bike["description"]);

?>

</td>





<td>



<a class="delete-btn"

href="../Controller/delete.php?action=bike&id=<?php echo $bike["id"]; ?>"

onclick="return confirm('Delete this bike?');">


Delete


</a>



</td>




</tr>



<?php


}


}

else

{


?>



<tr>


<td colspan="9">


No Selling Products Found


</td>


</tr>



<?php


}


?>



</table>



</div>




<br>




<a class="btn"

href="SellerDashboard.php">


Back To Dashboard


</a>




</div>



</div>







<footer class="footer">


© 2026 BikeZone | Seller Panel


</footer>





</body>


</html>