<?php

session_start();


if(!isset($_SESSION["logged_In"]) ||
   $_SESSION["role"] != "customer")
{
    header("Location: ../View/loginpage.php");
    exit;
}


include "../Model/db.php";


$customer_id = $_SESSION["user_id"];



// GET CUSTOMER CART ITEMS

$sql = "SELECT cart.bike_id,
               cart.quantity,
               bikes.seller_id,
               bikes.price,
               bikes.quantity AS stock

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





while($item = $result->fetch_assoc())
{


    $bike_id = $item["bike_id"];

    $quantity = $item["quantity"];

    $seller_id = $item["seller_id"];

    $price = $item["price"];

    $stock = $item["stock"];




    // CHECK STOCK

    if($quantity > $stock)
    {

        echo "Not enough stock available";

        exit;

    }



    // TOTAL PRICE

    $total_price = $price * $quantity;





    // INSERT ACTIVITY


    $insert = "INSERT INTO activity
               (bike_id,
                seller_id,
                customer_id,
                quantity,
                total_price,
                status)

               VALUES
               (?, ?, ?, ?, ?, ?)";



    $stmt2 = $conn->prepare($insert);



    $status = "Completed";



    $stmt2->bind_param(
        "iiiids",
        $bike_id,
        $seller_id,
        $customer_id,
        $quantity,
        $total_price,
        $status
    );



    $stmt2->execute();






    // UPDATE SELLER STOCK


    $update = "UPDATE bikes

               SET quantity = quantity - ?

               WHERE id=?";



    $stmt3 = $conn->prepare($update);



    $stmt3->bind_param(
        "ii",
        $quantity,
        $bike_id
    );



    $stmt3->execute();



}





// CLEAR CUSTOMER CART


$delete = "DELETE FROM cart

           WHERE customer_id=?";



$stmt4 = $conn->prepare($delete);



$stmt4->bind_param(
    "i",
    $customer_id
);



$stmt4->execute();





header("Location: ../View/CustomerDashboard.php");

exit;


?>