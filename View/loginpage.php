<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>
    <h1>User Login</h1>
    <form method="post"
          action="../Controller/loginValidation.php">
        <table>
            <tr>
                <td>
                    <label>Username:</label>
                </td>
                <td>
                    <input type="text"
                           name="username">
                </td>
            </tr>
            <tr>
                <td>
                    <label>Password:</label>
                </td>
                <td>
                    <input type="password"
                           name="password">
                </td>
            </tr>
            <tr>
                <td></td>
                <td>
                    <input type="submit"
                           name="login"
                           value="Login">
                    <input type="reset"
                           value="Reset">
                </td>
            </tr>
        </table>
    </form>
    <p>
        Don't have an account?
        <a href="registration.php">
            Register
        </a>
    </p>
</body>
</html>