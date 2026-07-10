<?php
include("includes/header.php");
include("includes/form_handlers/settings_handler.php")

?>

<div class="main_column column">

    <h4>Account Settings</h4>


    <br>
    <form id="uploadForm" action="upload_profile_pic.php" method="POST" enctype="multipart/form-data">
        <div class="upload-container">
            <label for="profileImageInput" class="upload-label">Upload new profile picture</label>
            <input type="file" id="profileImageInput" name="profileImage" accept="image/*" required>
            <div class="image-preview" id="imagePreview">
                <img id="previewImg" src="#" alt="Preview" style="display:none;">
            </div>
            <button type="submit" class="upload-btn">Upload</button>
        </div>
    </form>
    <br><br><br>

    Modify the values and click 'Update Details'

    <?php
    $user_data_query = mysqli_query($con, "SELECT first_name, last_name, email FROM users WHERE username='$userLoggedIn'");
    $row = mysqli_fetch_array($user_data_query);

    $first_name = $row['first_name'];
    $last_name = $row['last_name'];
    $email = $row['email'];
    ?>

    <form action="settings.php" method="POST">
        First Name: <input type="text" name="first_name" value="<?php echo $first_name; ?>" id="settings_input"><br>
        Last Name: <input type="text" name="last_name" value="<?php echo $last_name; ?>" id="settings_input"><br>
        Email: <input type="text" name="email" value="<?php echo $email; ?>" id="settings_input"><br>
        <input type="submit" name="update_details" id="save_details" value="Update Details" class="info settings_submit"><br>

        <?php echo $message; ?>
    </form>

    <h4>Change Password</h4>
    <form action="settings.php" method="POST">
        Old Password: <input type="password" name="old_password" id="settings_input"><br>
        New Password: <input type="password" name="new_password_1" id="settings_input"><br>
        New Password Again: <input type="password" name="new_password_2" id="settings_input"><br>

        <?php echo $password_message; ?>

        <input type="submit" name="update_password" id="save_details" value="Update Password" class="warning settings_submit"><br>
    </form>

    <h4>Close Account</h4>
    <form action="settings.php" method="POST">
        <input type="submit" name="close_account" value="Close Account" class="danger settings_submit">
    </form>

</div>

<script>
    $(document).ready(function() {
        $('#profileImageInput').on('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    $('#previewImg').attr('src', e.target.result).show();
                }
                reader.readAsDataURL(file);
            }
        });
    });
</script>