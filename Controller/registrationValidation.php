<?php

include "../Model/db.php";


if ($_SERVER["REQUEST_METHOD"] == "POST")
{

    $name = trim($_POST["name"] ?? "");

    $email = trim($_POST["email"] ?? "");

    $username = trim($_POST["username"] ?? "");

    $password = $_POST["password"] ?? "";

    $confirmPassword = $_POST["confirmPassword"] ?? "";

    $role = $_POST["role"] ?? "";


    /* NAME */

    if ($name == "")
    {
        die("Name cannot be empty.");
    }


    /* EMAIL */

    if ($email == "")
    {
        die("Email cannot be empty.");
    }


    if (!filter_var($email, FILTER_VALIDATE_EMAIL))
    {
        die("Invalid email.");
    }


    /* USERNAME */

    if ($username == "")
    {
        die("Username cannot be empty.");
    }


    if (strlen($username) < 5)
    {
        die("Username must be at least 5 characters.");
    }


    /* PASSWORD */

    if ($password == "")
    {
        die("Password cannot be empty.");
    }


    if (strlen($password) < 5)
    {
        die("Password must be at least 5 characters.");
    }


    /* CONFIRM PASSWORD */

    if ($password != $confirmPassword)
    {
        die("Passwords do not match.");
    }


    /* ROLE */

    if ($role != "seller" && $role != "customer" && $role != "admin")
    {
        die("Please select Seller or Customer.");
    }


    /*
        CHECK USERNAME
    */

    $sql = "SELECT id FROM users WHERE username = ?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param("s", $username);

    $stmt->execute();

    $result = $stmt->get_result();


    if ($result->num_rows > 0)
    {
        die("Username already exists. Please choose another username.");
    }


    /*
        PASSWORD HASH
    */

    $hashedPassword = password_hash(
        $password,
        PASSWORD_DEFAULT
    );


    /*
        INSERT USER
    */

    $sql = "INSERT INTO users
            (name, email, username, password, role)
            VALUES (?, ?, ?, ?, ?)";


    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "sssss",
        $name,
        $email,
        $username,
        $hashedPassword,
        $role
    );


    if ($stmt->execute())
    {
        echo "Registration Successful!";

        echo "<br><br>";

        echo "<a href='../View/loginpage.php'>";
        echo "Go to Login";
        echo "</a>";
    }
    else
    {
        echo "Registration Failed.";
    }

}

?>