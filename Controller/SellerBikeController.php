<?php

include "../Model/db.php";


session_start();


$name = "";
$brand = "";
$model = "";
$price = "";
$quantity = "";
$description = "";
$message = "";
$path = "";


$valid = true;


if (!isset($_SESSION["logged_In"]) ||
    $_SESSION["role"] != "seller")
{
    header("Location: ../View/loginpage.php");

    exit;
}


if ($_SERVER["REQUEST_METHOD"] == "POST")
{

    $name =
        trim($_POST["bike_name"] ?? "");

    $brand =
        trim($_POST["brand"] ?? "");

    $model =
        trim($_POST["model"] ?? "");

    $price =
        trim($_POST["price"] ?? "");

    $quantity =
        trim($_POST["quantity"] ?? "");

    $description =
        trim($_POST["description"] ?? "");

    $file =
        $_FILES["bike_image"] ?? [];


    /* BIKE NAME */

    if(empty($name))
    {
        $message = "Bike name is required";

        $valid = false;
    }


    /* BRAND */

    if(empty($brand))
    {
        $message = "Brand is required";

        $valid = false;
    }


    /* MODEL */

    if(empty($model))
    {
        $message = "Model is required";

        $valid = false;
    }


    /* PRICE */

    if(empty($price) || $price <= 0)
    {
        $message = "Price must be greater than 0";

        $valid = false;
    }


    /* QUANTITY */

    if(empty($quantity) || $quantity <= 0)
    {
        $message = "Quantity must be greater than 0";

        $valid = false;
    }


    /* DESCRIPTION */

    if(empty($description))
    {
        $message = "Description is required";

        $valid = false;
    }


    /* IMAGE */

    if(empty($file["name"]))
    {
        $message = "Please select a bike image";

        $valid = false;
    }


    if($valid)
    {

        /* UPLOAD IMAGE */

        $uploadDirectory = "../Uploads/";

        $imageName =
            basename($file["name"]);

        $path =
            $uploadDirectory . $imageName;


        move_uploaded_file(
            $file["tmp_name"],
            $path
        );


        /* GET LOGGED-IN SELLER ID */

        $seller_id =
            $_SESSION["user_id"];


        /* INSERT BIKE */

        $sql = "INSERT INTO bikes
                (seller_id, name, brand, model,
                 price, quantity, description, image)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";


        $stmt =
            $conn->prepare($sql);


        $stmt->bind_param(
            "isssdiss",
            $seller_id,
            $name,
            $brand,
            $model,
            $price,
            $quantity,
            $description,
            $path
        );


        if($stmt->execute())
        {
            $message =
                "Bike posted successfully!";
        }
        else
        {
            $message =
                "Failed to post bike.";
        }

    }

}

?>