<?php
include("includes/header.php");

if (isset($_POST['cancel'])) {
    header("Location: settings.php");
}

if (isset($_POST['close_account'])) {
    $close_query = mysqli_query($con, "UPDATE users SET user_closed ='yes' WHERE username='$userLoggedIn'");
    session_destroy();
    header("Location: register.php");
}
?>

<div class="main_column column">
    <h4>Close Account</h4>

    Are you sure you want to close your account? <br><br>
    Closing your account will hide your profile and activity from other users <br><br>
    You may reopen the account by simply logging in with your original login details <br><br>

    <form action="close_account.php" method="POST">
        <input type="submit" name="close_account" id="close_account" value="Yes! Close account" class="danger settings_submit">
        <input type="submit" name="cancel" id="update_details" value="No, dont close it." class="info settings_submit">
    </form>

</div>