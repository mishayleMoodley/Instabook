<?php
require 'config/config.php';
require 'includes/form_handlers/registerHandler.php';
require 'includes/form_handlers/loginHandler.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>This is Instabook</title>
    <link rel="stylesheet" href="assets/css/register_style.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.4/jquery.min.js"></script>
    <script src="assets/js/register.js"></script>
</head>

<body>

    <?php
    if (isset($_POST['regButton'])) {
        echo '
        <script>
            $(document).ready(function() {
                $("first").hide();
                $("second").show();
    });
        </script>
        ';
    }
    ?>
    <div class="wrapper">

        <div class="loginBox">
            <div class="loginHeader">
                <h1>Instabook</h1>
                Login or Register
            </div>

            <!-- Login Form -->

            <div id="first">
                <form action="register.php" method="POST">
                    <input type="email" name="logEmail" placeholder="Email Address"
                        value="<?php
                                if (isset($_SESSION['logEmail'])) {
                                    echo $_SESSION['logEmail'];
                                }
                                ?> " required>
                    <br>
                    <input type="password" name="logPassword" placeholder="Password">
                    <br>
                    <?php
                    if (in_array("Email or password was incorrect <br>", $errorArray)) {
                        echo "Email or password is incorrect <br>";
                    }
                    ?>
                    <input type="submit" name="logButton" value="Login">
                    <br>
                    <a href="#" id="signup" class="signup">Need an account? Click to Register! </a>

                </form>
            </div>

            <!-- Registration form -->

            <div id="second">
                <form action="register.php" method="POST">
                    <input type="text" name="regFirstName" placeholder="First Name"
                        value="<?php
                                if (isset($_SESSION['regFirstName'])) {
                                    echo $_SESSION['regFirstName'];
                                }
                                ?>" required>
                    <br>
                    <!-- error message for name -->

                    <?php
                    if (in_array("Your first name needs to be between 2 and 25 characters <br>", $errorArray))
                        echo "Your first name needs to be between 2 and 25 characters <br>";
                    ?>

                    <input type="text" name="regLastName" placeholder="Last Name"
                        value="<?php
                                if (isset($_SESSION['regLastName'])) {
                                    echo $_SESSION['regLastName'];
                                }
                                ?>" required>
                    <br>
                    <!-- error message for last name -->

                    <?php
                    if (in_array("Your last name needs to be between 2 and 25 characters <br>", $errorArray))
                        echo "Your last name needs to be between 2 and 25 characters <br>";
                    ?>

                    <input type="email" name="regEmail" placeholder="Email"
                        value="<?php
                                if (isset($_SESSION['regEmail'])) {
                                    echo $_SESSION['regEmail'];
                                }
                                ?>" required>
                    <br>
                    <!-- error message for email already used -->

                    <?php
                    if (in_array("Email is already in use <br>", $errorArray))
                        echo "Email is already in use<br>";
                    ?>

                    <input type="email" name="regConfirmEmail" placeholder="Confirm Email"
                        value="<?php
                                if (isset($_SESSION['regConfirmEmail'])) {
                                    echo $_SESSION['regConfirmEmail'];
                                }
                                ?>" required>
                    <br>
                    <!-- error message for email already used again -->

                    <?php
                    if (in_array("Email is already in use <br>", $errorArray)) //display email already used
                        echo "Email is already in use<br>";
                    else if (in_array("Invalid Email Format <br>", $errorArray)) //display if email is not formatted properly 
                        echo "Invalid Email Format <br>";
                    else if (in_array("Emails don't match <br>", $errorArray)) //display if emails dont match 
                        echo "Emails don't match <br>";
                    ?>

                    <input type="password" name="regPassword" placeholder="Password" required>
                    <br>
                    <input type="password" name="regConfirmPass" placeholder="Confirm Password" required>
                    <br>

                    <!-- error messages for passwords-->

                    <?php
                    //display if passwords dont match
                    if (in_array("Your passwords don't match<br>", $errorArray))
                        echo "Your passwords don't match<br>";

                    //display if password contains non english characters
                    else if (in_array("Your password can only contain english characters or numbers<br>", $errorArray))
                        echo "Your password can only contain english characters or numbers<br>";

                    //display if password is too long/short 
                    else if (in_array("Your password needs to be between 5 and 30 characters <br>", $errorArray))
                        echo "Your password needs to be between 5 and 30 characters <br>";
                    ?>

                    <input type="submit" name="regButton" value="Register">
                    <br>
                    <?php if (in_array("<span style ='color: #14C800;'>You have successfully made an account, Please now login </span><br>", $errorArray))
                        echo "<span style ='color: #14C800;'>You have successfully made an account, Please now login </span><br>";
                    ?>
                    <a href="#" id="signin" class="signup">Already have an Account? Click to Sign In</a>
                </form>
            </div>


        </div>
</body>

</html>