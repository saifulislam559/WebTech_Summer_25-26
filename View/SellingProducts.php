<?php

session_start();



if (!isset($_SESSION["logged_In"]) ||
    $_SESSION["role"] != "seller")

{

    header("Location: loginpage.php");

    exit;

}



include "../Model/db.php";



$seller_id = $_SESSION["user_id"];



$sql = "SELECT * FROM bikes

        WHERE seller_id = ?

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

<title>Selling Products</title>


</head>


<body>


<h1>Selling Products</h1>



<table border="1">


<tr>


<th>ID</th>

<th>Bike Image</th>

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


while($bike = $result->fetch_assoc())

{


?>


<tr>


<td>

<?php echo $bike["id"]; ?>

</td>



<td>


<img

src="<?php echo $bike["image"]; ?>"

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

echo $bike["price"];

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


<a href="../Controller/delete.php?action=bike&id=<?php echo $bike["id"]; ?>"


onclick="return confirm('Are you sure you want to delete this bike?');">


<input type="button" value="Delete">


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




<br>



<a href="SellerDashboard.php">

Back to Dashboard

</a>



</body>


</html>