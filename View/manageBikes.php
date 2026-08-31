<?php

session_start();


/* ADMIN SECURITY */

if (!isset($_SESSION["logged_In"]) ||
    $_SESSION["role"] != "admin")
{
    header("Location: loginpage.php");
    exit;
}


include "../Model/db.php";


/* GET BIKES */

$sql = "SELECT bikes.id,
               bikes.name,
               bikes.brand,
               bikes.model,
               bikes.price,
               bikes.quantity,
               bikes.description,
               bikes.image,
               users.username AS seller

        FROM bikes

        INNER JOIN users
        ON bikes.seller_id = users.id

        ORDER BY bikes.id DESC";


$result = $conn->query($sql);

?>

<!DOCTYPE html>

<html>

<head>

    <title>Manage Bikes</title>

</head>

<body>


<h1>Manage Bikes</h1>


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

        <th>Seller</th>

    </tr>


    <?php

    if ($result->num_rows > 0)
    {

        while ($bike = $result->fetch_assoc())
        {

    ?>

    <tr>

        <td>
            <?php echo $bike["id"]; ?>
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
            <?php
            echo htmlspecialchars($bike["seller"]);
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

        <td colspan="9">

            No Bikes Found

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