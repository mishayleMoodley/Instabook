<?php
include("config/config.php");
if (!isset($_SESSION['username'])) {
    header("Location: register.php");
    exit();
}

$username = $_SESSION['username'];

if (isset($_FILES['profileImage']) && $_FILES['profileImage']['error'] === 0) {
    $targetDir = "uploads/";
    $fileName = basename($_FILES["profileImage"]["name"]);
    $targetFilePath = $targetDir . time() . "_" . $fileName;

    $fileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));
    $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];

    if (in_array($fileType, $allowedTypes)) {
        if (move_uploaded_file($_FILES["profileImage"]["tmp_name"], $targetFilePath)) {
            include("includes/config.php");
            $update = mysqli_query($con, "UPDATE users SET profile_pic='$targetFilePath' WHERE username='$username'");
            if ($update) {
                echo "<script>alert('Profile picture updated successfully!'); window.location.href='profile.php?profile_username=$username';</script>";
            } else {
                echo "Database update failed.";
            }
        } else {
            echo "Failed to upload image.";
        }
    } else {
        echo "Invalid file type. Only JPG, JPEG, PNG, and GIF allowed.";
    }
} else {
    echo "No file uploaded or upload error.";
}
