<?php

session_start();


// SELLER SECURITY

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


<title>Add New Bike</title>


<link rel="stylesheet" href="../Assets/css/style.css">



<style>


.form-box{

    width:600px;

    margin:auto;

}



.form-group{

    margin-bottom:20px;

}



.form-group label{

    display:block;

    margin-bottom:8px;

    font-weight:bold;

}



.form-group input,
.form-group textarea{


    width:100%;

    padding:12px;

    border:1px solid #ddd;

    border-radius:8px;

    font-size:15px;


}



.form-group textarea{

    height:100px;

    resize:none;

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


<a href="SellingProducts.php">

My Products

</a>


<a href="logout.php">

Logout

</a>


</div>


</header>







<div class="container">



<div class="card form-box">



<h1>

Add New Bike

</h1>



<br>




<form method="POST"

action="../Controller/SellerBikeController.php"

enctype="multipart/form-data">





<div class="form-group">


<label>

Bike Name

</label>


<input type="text"

name="name"

placeholder="Enter bike name"

required>


</div>






<div class="form-group">


<label>

Brand

</label>


<input type="text"

name="brand"

placeholder="Enter brand"

required>


</div>






<div class="form-group">


<label>

Model

</label>


<input type="text"

name="model"

placeholder="Enter model"

required>


</div>






<div class="form-group">


<label>

Price

</label>


<input type="number"

name="price"

placeholder="Enter price"

required>


</div>







<div class="form-group">


<label>

Quantity

</label>


<input type="number"

name="quantity"

placeholder="Available quantity"

required>


</div>






<div class="form-group">


<label>

Description

</label>


<textarea

name="description"

placeholder="Write bike details">

</textarea>


</div>







<div class="form-group">


<label>

Bike Image

</label>


<input type="file"

name="image"

required>


</div>







<input class="btn"

type="submit"

value="Add Bike">





</form>



</div>



</div>







<footer class="footer">


© 2026 BikeZone | Seller Panel


</footer>



</body>


</html>