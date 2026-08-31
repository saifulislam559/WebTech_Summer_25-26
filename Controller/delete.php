<?php

session_start();

include "../Model/db.php";


// Check user login

if(!isset($_SESSION["logged_In"]))
{
    header("Location: ../View/loginpage.php");
    exit;
}



// Get delete information

$action = $_GET["action"] ?? "";

$id = $_GET["id"] ?? "";



// ================================
// 1. ADMIN DELETE USER
// ================================

if($action == "user")
{


    // Only admin allowed

    if($_SESSION["role"] != "admin")
    {
        die("Access Denied");
    }



    // Delete user

    $sql = "DELETE FROM users WHERE id=?";


    $stmt = $conn->prepare($sql);


    $stmt->bind_param(
        "i",
        $id
    );


    if($stmt->execute())
    {
        header("Location: ../View/manageUsers.php");
        exit;
    }
    else
    {
        echo "User delete failed";
    }


}




// ================================
// 2. SELLER DELETE BIKE
// ================================

else if($action == "bike")
{


    // Only seller allowed

    if($_SESSION["role"] != "seller")
    {
        die("Access Denied");
    }



    // Logged in seller ID

    $seller_id = $_SESSION["user_id"];



    /*
       Delete only seller's own bike
    */

    $sql = "DELETE FROM bikes
            WHERE id=? 
            AND seller_id=?";



    $stmt = $conn->prepare($sql);



    $stmt->bind_param(
        "ii",
        $id,
        $seller_id
    );



    if($stmt->execute())
    {

        header("Location: ../View/SellingProduct.php");

        exit;

    }
    else
    {
        echo "Bike delete failed";
    }


}

// ================================
// CUSTOMER REMOVE CART ITEM
// ================================

else if($action == "cart")
{


    if($_SESSION["role"] != "customer")
    {
        die("Access Denied");
    }



    $customer_id = $_SESSION["user_id"];



    $sql = "DELETE FROM cart

            WHERE id=?

            AND customer_id=?";



    $stmt = $conn->prepare($sql);



    $stmt->bind_param(
        "ii",
        $id,
        $customer_id
    );



    $stmt->execute();



    header("Location: ../View/BuyingCart.php");

    exit;


}


// ================================
// INVALID REQUEST
// ================================

else
{

    echo "Invalid Delete Request";

}


?>