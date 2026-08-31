<?php

session_start();

include "../Model/db.php";


$name = "";
$password = "";
$message = "";

$remember = false;


/* REMEMBER USER */

if (isset($_COOKIE["remember_user"]))
{
    $name = $_COOKIE["remember_user"];

    $remember = true;
}


/* LOGIN */

if ($_SERVER["REQUEST_METHOD"] == "POST")
{
    $name = trim($_POST["username"] ?? "");

    $password = trim($_POST["password"] ?? "");

    $remember = isset($_POST["rememberuser"]) &&
                $_POST["rememberuser"] == "1";


    $valid = true;


    /* USERNAME VALIDATION */

    if (empty($name) || strlen($name) < 5)
    {
        $message = "Username must be at least 5 characters";

        $valid = false;
    }


    /* PASSWORD VALIDATION */

    if (empty($password) || strlen($password) < 5)
    {
        $message .= "\nPassword must be at least 5 characters";

        $valid = false;
    }


    /* IF BASIC VALIDATION IS OK */

    if ($valid)
    {

        /* FIND USER */

        $sql = "SELECT * FROM users WHERE username = ?";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param("s", $name);

        $stmt->execute();

        $result = $stmt->get_result();


        /* USER FOUND */

        if ($result->num_rows == 1)
        {

            $user = $result->fetch_assoc();


            /* CHECK PASSWORD */

            if (password_verify($password, $user["password"]))
            {

                /* CREATE SESSION */

                $_SESSION["logged_In"] = true;

                $_SESSION["username"] = $user["username"];

                $_SESSION["user_id"] = $user["id"];

                $_SESSION["role"] = $user["role"];


                /* REMEMBER USER */

                if ($remember)
                {
                    setcookie(
                        "remember_user",
                        $name,
                        time() + 86400 * 30,
                        "/"
                    );
                }
                else
                {
                    setcookie(
                        "remember_user",
                        "",
                        time() - 3600,
                        "/"
                    );
                }


                /* REDIRECT ACCORDING TO ROLE */

                if ($user["role"] == "admin")
                {
                    header("Location: ../View/admin.php");

                    exit;
                }


                else if ($user["role"] == "seller")
                {
                    header("Location: ../View/SellerDashboard.php");

                    exit;
                }


                else if ($user["role"] == "customer")
                {
                    header("Location: ../View/CustomerDashboard.php");

                    exit;
                }

            }

            else
            {
                $message = "Incorrect Password";
            }

        }

        else
        {
            $message = "Username not found";
        }

    }
}

?>