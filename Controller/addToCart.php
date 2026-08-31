<?php


session_start();



if (!isset($_SESSION["logged_In"]) ||
    $_SESSION["role"] != "customer")

{

    header("Location: ../View/loginpage.php");

    exit;

}



include "../Model/db.php";



if($_SERVER["REQUEST_METHOD"] == "POST")

{


    $bike_id = $_POST["bike_id"];


    $quantity = $_POST["quantity"];



    $customer_id = $_SESSION["user_id"];





    // CHECK AVAILABLE STOCK


    $stockQuery = "SELECT quantity

                   FROM bikes

                   WHERE id=?";



    $stmt = $conn->prepare($stockQuery);



    $stmt->bind_param(
        "i",
        $bike_id
    );



    $stmt->execute();



    $stockResult = $stmt->get_result();



    $bike = $stockResult->fetch_assoc();



    if($quantity > $bike["quantity"])

    {

        echo "Not enough stock available";

        exit;

    }





    // CHECK ALREADY IN CART



    $check = "SELECT *

              FROM cart

              WHERE customer_id=?

              AND bike_id=?";



    $stmt = $conn->prepare($check);



    $stmt->bind_param(
        "ii",
        $customer_id,
        $bike_id
    );



    $stmt->execute();



    $result = $stmt->get_result();





    if($result->num_rows > 0)

    {


        // UPDATE QUANTITY


        $update = "UPDATE cart

                   SET quantity = quantity + ?

                   WHERE customer_id=?

                   AND bike_id=?";



        $stmt = $conn->prepare($update);



        $stmt->bind_param(
            "iii",
            $quantity,
            $customer_id,
            $bike_id
        );



        $stmt->execute();



    }


    else

    {


        // INSERT NEW ITEM


        $insert = "INSERT INTO cart

                   (customer_id,bike_id,quantity)

                   VALUES (?,?,?)";



        $stmt = $conn->prepare($insert);



        $stmt->bind_param(
            "iii",
            $customer_id,
            $bike_id,
            $quantity
        );



        $stmt->execute();



    }



    header("Location: ../View/BuyingCart.php");

    exit;


}



?>