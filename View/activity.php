<?php

session_start();


// ADMIN SECURITY

if (!isset($_SESSION["logged_In"]) ||
    $_SESSION["role"] != "admin")
{
    header("Location: loginpage.php");
    exit;
}


include "../Model/db.php";



// GET ACTIVITY DATA


$sql = "SELECT 

        activity.id,

        bikes.name AS bike_name,

        seller.username AS seller_name,

        customer.username AS customer_name,

        activity.quantity,

        activity.total_price,

        activity.status,

        activity.created_at


        FROM activity


        INNER JOIN bikes

        ON activity.bike_id = bikes.id



        INNER JOIN users AS seller

        ON activity.seller_id = seller.id



        INNER JOIN users AS customer

        ON activity.customer_id = customer.id



        ORDER BY activity.id DESC";



$result = $conn->query($sql);



?>


<!DOCTYPE html>

<html>


<head>

<title>Buy & Sell Activity</title>

</head>



<body>



<h1>Buy & Sell Activity</h1>



<table border="1" cellpadding="10">


<tr>

<th>ID</th>

<th>Bike Name</th>

<th>Seller</th>

<th>Customer</th>

<th>Quantity</th>

<th>Total Price</th>

<th>Status</th>

<th>Date</th>


</tr>



<?php


if($result->num_rows > 0)

{


while($activity = $result->fetch_assoc())

{


?>


<tr>


<td>

<?php

echo $activity["id"];

?>

</td>



<td>

<?php

echo htmlspecialchars($activity["bike_name"]);

?>

</td>




<td>

<?php

echo htmlspecialchars($activity["seller_name"]);

?>

</td>




<td>

<?php

echo htmlspecialchars($activity["customer_name"]);

?>

</td>




<td>

<?php

echo $activity["quantity"];

?>

</td>




<td>

<?php

echo $activity["total_price"];

?>

</td>




<td>

<?php

echo htmlspecialchars($activity["status"]);

?>

</td>




<td>

<?php

echo $activity["created_at"];

?>

</td>



</tr>



<?php


}


}

else

{


?>


<tr>


<td colspan="8">

No Buying Activity Found

</td>


</tr>


<?php


}


?>


</table>



<br>



<a href="admin.php">


<input type="button"

value="Back to Dashboard">


</a>




</body>


</html>