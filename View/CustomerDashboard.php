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



// SEARCH VARIABLE

$search = "";



// CHECK SEARCH

if(isset($_GET["search"]))
{
    $search = trim($_GET["search"]);
}



// GET BIKES


if($search != "")
{

    // SEARCH BY NAME, BRAND, MODEL

    $sql = "SELECT *
            FROM bikes
            WHERE name LIKE ?
            OR brand LIKE ?
            OR model LIKE ?
            ORDER BY id DESC";


    $stmt = $conn->prepare($sql);


    $searchValue = "%" . $search . "%";


    $stmt->bind_param(
        "sss",
        $searchValue,
        $searchValue,
        $searchValue
    );


    $stmt->execute();


    $result = $stmt->get_result();

}

else
{

    // SHOW ALL BIKES

    $sql = "SELECT *
            FROM bikes
            ORDER BY id DESC";


    $result = $conn->query($sql);

}



?>


<!DOCTYPE html>

<html>


<head>

<title>Customer Dashboard</title>


</head>



<body>



<h1>Customer Dashboard</h1>



<h2>

Welcome,

<?php

echo htmlspecialchars($_SESSION["username"]);

?>

</h2>



<br>



<!-- SEARCH SECTION -->


<form method="GET">


<input type="text"

       name="search"

       placeholder="Search by bike name, brand or model"

       value="<?php echo htmlspecialchars($search); ?>">



<input type="submit"

       value="Search">



</form>




<br>


<!-- HOME BUTTON -->


<a href="CustomerDashboard.php">


<input type="button"

       value="Home Page">


</a>



<br><br>





<h2>

Available Bikes

</h2>




<table border="1" cellpadding="10">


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


while($bike = $result->fetch_assoc())

{


?>


<tr>



<td>

<?php

echo $bike["id"];

?>

</td>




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

echo htmlspecialchars($bike["quantity"]);

?>

</td>




<td>

<?php

echo htmlspecialchars($bike["description"]);

?>

</td>




<td>


<a href="BikeDetails.php?id=<?php echo $bike["id"]; ?>">


<input type="button"

       value="View Details">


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


No Bike Found


</td>


</tr>


<?php


}



?>


</table>




<br><br>



<a href="BuyingCart.php">


<input type="button"

       value="My Buying Cart">


</a>



<br><br>




<a href="logout.php">


<input type="button"

       value="Logout">


</a>




</body>


</html>