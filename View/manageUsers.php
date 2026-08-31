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


/* GET USERS */

$sql = "SELECT id, name, email, username, role
        FROM users
        ORDER BY id DESC";


$result = $conn->query($sql);

?>

<!DOCTYPE html>

<html>

<head>

    <title>Manage Users</title>

</head>

<body>


<h1>Manage Users</h1>



<table border="1" cellpadding="10">


<tr>

    <th>ID</th>

    <th>Name</th>

    <th>Email</th>

    <th>Username</th>

    <th>Role</th>

    <th>Action</th>

</tr>



<?php

if ($result->num_rows > 0)
{

    while ($user = $result->fetch_assoc())

    {

?>

<tr>


<td>

<?php echo $user["id"]; ?>

</td>



<td>

<?php

echo htmlspecialchars($user["name"]);

?>

</td>



<td>

<?php

echo htmlspecialchars($user["email"]);

?>

</td>



<td>

<?php

echo htmlspecialchars($user["username"]);

?>

</td>



<td>

<?php

echo htmlspecialchars($user["role"]);

?>

</td>



<td>


<a href="../Controller/delete.php?action=user&id=<?php echo $user["id"]; ?>"

onclick="return confirm('Are you sure you want to delete this user?');">


<input type="button" value="Delete">


</a>


</td>


</tr>


<?php

    }

}

else

{

?>


<tr>

<td colspan="6">

No Users Found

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