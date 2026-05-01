<?php
require 'config/database.php';

// Get adduser form data 
if (isset($_POST['submit'])) {
    $firstname = filter_var($_POST['firstname'], FILTER_SANITIZE_SPECIAL_CHARS);
    $lastname = filter_var($_POST['lastname'], FILTER_SANITIZE_SPECIAL_CHARS);
    $username = filter_var($_POST['username'], FILTER_SANITIZE_SPECIAL_CHARS);
    $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
    $createpassword = filter_var($_POST['createpassword'], FILTER_SANITIZE_SPECIAL_CHARS);
    $confirmpassword = filter_var($_POST['confirmpassword'], FILTER_SANITIZE_SPECIAL_CHARS);
    $is_admin = filter_var($_POST['userrole'], FILTER_SANITIZE_NUMBER_INT);
    $avatar = $_FILES['avatar'];
    if (!$firstname) {
        $_SESSION['add-user'] = "Please enter your First Name";
    } else if (!$lastname) {
        $_SESSION['add-user'] = "Please enter your Last Name";
    } else if (!$username) {
        $_SESSION['add-user'] = "Please enter your Username";
    } else if (!$email) {
        $_SESSION['add-user'] = "Please enter a valid Email";
    } else if ($createpassword !== $confirmpassword) {
        $_SESSION['add-user'] = "Passwords do not match.";
    } else if (strlen($createpassword) < 6) {
        $_SESSION['add-user'] = "Password must be at least 6 characters long";
    } else if (!preg_match('/[\W_]/', $createpassword)) {
        $_SESSION['add-user'] = "Password must include at least one special character";
    } else if (!preg_match('/[A-Z]/', $createpassword)) {
        $_SESSION['add-user'] = "Password must include at least one uppercase letter.";
    } else if (!preg_match('/[a-z]/', $createpassword)) {
        $_SESSION['add-user'] = "Password must include at least one lowercase letter.";
    } else if (!preg_match('/[0-9]/', $createpassword)) {
        $_SESSION['add-user'] = "Password must include at least one number.";
        // } else if (!$avatar['name']) {
        //     $_SESSION['add-user'] = "Please upload your Avatar";
    } else {
        $hashed_password = password_hash($createpassword, PASSWORD_DEFAULT);

        // Check if username or email already exists
        $user_check_query = "SELECT * FROM users WHERE username ='$username' OR email = '$email'";
        $user_check_result = mysqli_query($connection, $user_check_query);
        if (mysqli_num_rows($user_check_result) > 0) {
            $_SESSION['add-user'] = "Username or Email already exists";
        } else {
            // Rename avatar
            $time = time(); // Unique name
            $avatar_name = $time . $avatar['name'];
            $avatar_tmp_name = $avatar['tmp_name'];
            $avatar_destination_path = '../image/' . $avatar_name;

            // Ensure file is an image
            $allowed_files = ['png', 'jpg', 'jpeg'];
            $extension = pathinfo($avatar_name, PATHINFO_EXTENSION);
            if (in_array($extension, $allowed_files)) {
                if ($avatar['size'] < 1000000) {
                    move_uploaded_file($avatar_tmp_name, $avatar_destination_path);
                } else {
                    $_SESSION['add-user'] = "File size too big. Should be less than 1MB";
                }
            } else {
                $_SESSION['add-user'] = "File should be PNG, JPG, or JPEG";
            }
        }
    }

    if (isset($_SESSION["add-user"])) {
        $_SESSION['add-user-data'] = $_POST; // Pass data back to the signup page
        header('location:' . ROOT_URL . 'admin/add-user.php');
        die();
    } else {
        $insert_user_query = "INSERT INTO users SET firstname='$firstname', lastname='$lastname', username= '$username', email= '$username', password = '$hashed_password', avatar = '$avatar_name', is_admin='$is_admin'";

        $insert_user_result = mysqli_query($connection, $insert_user_query);
        if (!mysqli_error($connection)) {
            $_SESSION["add-user-success"] = "New user $firstname $lastname added successfully.";
            header('location: ' . ROOT_URL . 'admin/manage-users.php');
            die();
        }
    }
} else {
    header('location: ' . ROOT_URL . 'admin/add-user.php');
    die();
}
?>