<!DOCTYPE html>

<html>

<head>

    <title>Registration</title>

</head>

<body>

    <h1>User Registration</h1>

    <form method="post"
          action="../Controller/registrationValidation.php">

        <table>

            <tr>

                <td>
                    <label>Name:</label>
                </td>

                <td>
                    <input type="text"
                           name="name">
                </td>

            </tr>


            <tr>

                <td>
                    <label>Email:</label>
                </td>

                <td>
                    <input type="email"
                           name="email">
                </td>

            </tr>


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

                <td>
                    <label>Confirm Password:</label>
                </td>

                <td>
                    <input type="password"
                           name="confirmPassword">
                </td>

            </tr>


            <tr>

                <td>
                    <label>Register As:</label>
                </td>

                <td>

                    <input type="radio"
                           name="role"
                           value="seller">

                    Seller

                    <br>

                    <input type="radio"
                           name="role"
                           value="customer">

                    Customer

                    <!--<br>

                    <input type="radio"
                           name="role"
                           value="admin">

                    admin-->

                </td>

            </tr>


            <tr>

                <td></td>

                <td>

                    <input type="submit"
                           name="register"
                           value="Register">

                    <input type="reset"
                           value="Reset">

                </td>

            </tr>

        </table>

    </form>


    <p>

        Already have an account?

        <a href="loginpage.php">
            Login
        </a>

    </p>

</body>

</html>