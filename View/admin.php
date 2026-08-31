<?php

session_start();

if (!isset($_SESSION["logged_In"]) ||
    $_SESSION["role"] != "admin")
{
    header("Location: loginpage.php");
    exit;
}

?>

<!DOCTYPE html>

<html>

<head>

    <title>Admin Dashboard</title>

</head>

<body>

    <h1>Admin Dashboard</h1>

    <h2>
        Welcome,
        <?php echo htmlspecialchars($_SESSION["username"]); ?>
    </h2>


    <br>


    <!-- MANAGE USERS -->

    <a href="manageUsers.php">

        <input type="button"
               value="Manage Users">

    </a>


    <br><br>


    <!-- MANAGE BIKES -->

    <a href="manageBikes.php">

        <input type="button"
               value="Manage Bikes">

    </a>


    <br><br>


    <!-- ACTIVITY -->

    <a href="activity.php">

        <input type="button"
               value="Buy and Sell Activity">

    </a>


    <br><br>


    <!-- LOGOUT -->

    <a href="logout.php">

        <input type="button"
               value="Logout">

    </a>

</body>

</html>