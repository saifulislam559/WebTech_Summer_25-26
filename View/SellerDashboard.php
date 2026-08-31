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



// COUNT SELLER PRODUCTS

$seller_id = $_SESSION["user_id"];



$sql = "SELECT COUNT(*) AS total

        FROM bikes

        WHERE seller_id=?";



$stmt = $conn->prepare($sql);


$stmt->bind_param(
    "i",
    $seller_id
);


$stmt->execute();


$result = $stmt->get_result();


$totalProducts = $result->fetch_assoc()["total"];



?>



<!DOCTYPE html>

<html>


<head>


<title>Seller Dashboard</title>


<link rel="stylesheet" href="../Assets/css/style.css">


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


<a href="logout.php">

Logout

</a>


</div>


</header>






<div class="container">



<h1>

Welcome,

<?php

echo htmlspecialchars($_SESSION["username"]);

?>

</h1>



<br>




<div class="dashboard">



<div class="dashboard-card">


<h2>

<?php echo $totalProducts; ?>

</h2>


<p>

My Products

</p>


</div>



<div class="dashboard-card">


<h2>

🚲

</h2>


<p>

Sell New Bike

</p>


</div>



<div class="dashboard-card">


<h2>

📦

</h2>


<p>

Manage Products

</p>


</div>



</div>





<br><br>




<div class="card">


<h2>

Seller Management

</h2>


<br>



<a class="btn"

href="SellBike.php">


+ Add New Bike


</a>




&nbsp;



<a class="btn"

href="SellingProducts.php">


My Selling Products


</a>




</div>




</div>







<footer class="footer">


© 2026 BikeZone | Seller Panel


</footer>




</body>


</html>