<?php

session_start();


// CUSTOMER SECURITY

if (!isset($_SESSION["logged_In"]) ||
    $_SESSION["role"] != "customer")
{
    header("Location: loginpage.php");
    exit;
}


include "../Model/db.php";



$customer_id = $_SESSION["user_id"];



// GET CART ITEMS


$sql = "SELECT cart.id AS cart_id,
      
               cart.quantity AS cart_quantity,
               bikes.name,

               bikes.brand,

               bikes.model,

               bikes.price,

               bikes.quantity,

               bikes.image,

               bikes.description,

               users.username AS seller


        FROM cart


        INNER JOIN bikes

        ON cart.bike_id = bikes.id


        INNER JOIN users

        ON bikes.seller_id = users.id


        WHERE cart.customer_id = ?";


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

<title>My Buying Cart</title>


</head>


<body>



<h1>My Buying Cart</h1>



<table border="1" cellpadding="10">


<tr>

<th>Image</th>

<th>Bike Name</th>

<th>Brand</th>

<th>Model</th>

<th>Price</th>
<th>Quantity</th>
<th>Subtotal</th>

<th>Seller</th>

<th>Description</th>

<th>Action</th>


</tr>



<?php


$total = 0;



if($result->num_rows > 0)

{


while($bike = $result->fetch_assoc())

{


$total += $bike["price"] * $bike["cart_quantity"];



?>


<tr>


<td>


<img

src="<?php echo htmlspecialchars($bike["image"]); ?>"

width="100"

height="80"


>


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




<td>

<?php

echo htmlspecialchars($bike["price"]);

?>

</td>


<td>

<?php

echo $bike["cart_quantity"];

?>

</td>

<td>

<?php

$subtotal = $bike["price"] * $bike["cart_quantity"];

echo $subtotal;

?>

</td>


<td>

<?php

echo htmlspecialchars($bike["seller"]);

?>

</td>




<td>

<?php

echo htmlspecialchars($bike["description"]);

?>

</td>




<td>


<a href="../Controller/delete.php?action=cart&id=<?php echo $bike["cart_id"]; ?>"


onclick="return confirm('Remove this bike from cart?');">


<input type="button"

value="Remove">


</a>


</td>



</tr>



<?php


}


?>


<tr>


<td colspan="4">

<b>Total</b>

</td>


<td colspan="4">


<b>

<?php echo $total; ?>

</b>


</td>


</tr>



<?php


}

else

{


?>


<tr>


<td colspan="8">


Your cart is empty


</td>


</tr>


<?php


}


?>


</table>

<br><br>

<a href="../Controller/buyNow.php">

<input type="button" value="Buy Now">

</a>

<br><br>
<a href="CustomerDashboard.php">


<input type="button"

value="Continue Shopping">


</a>



<br><br>



<a href="logout.php">


<input type="button"

value="Logout">


</a>



</body>


</html>