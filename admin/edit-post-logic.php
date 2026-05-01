<?php
require 'config/database.php';
unset($_SESSION['edit-post']);

if (isset($_POST['submit'])) {
    $id = $_POST['id'];
    $title = filter_var($_POST['title'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $body = filter_var($_POST['body'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $category_id = filter_var($_POST['category'], FILTER_SANITIZE_NUMBER_INT);
    $is_featured = filter_var($_POST['is_featured'], FILTER_SANITIZE_NUMBER_INT);
    $is_featured = $is_featured == 1 ?: 0;

    if (!$title || !$body) {
        $_SESSION['edit-post'] = "Invalid input.";
    }

    if (isset($_SESSION['edit-post'])) {
        header('location: ' . ROOT_URL . 'admin/edit-post.php?' . "id=$id");
    } else {

        //set all the post is_featured 0
        if ($is_featured == 1) {
            $zero_all_is_featured_query = "UPDATE posts SET is_featured = 0";
            $zero_all_is_featured_result = mysqli_query($connection, $zero_all_is_featured_query);
        }
        $query = "UPDATE posts SET title = '$title' ,body ='$body',category_id=$category_id,is_featured=$is_featured WHERE id=$id";
        $result = mysqli_query($connection, $query);
        if (!mysqli_errno($connection)) {
            $_SESSION["edit-post-success"] = "Post Update successfully";
            header('location: ' . ROOT_URL . "admin/");
            die();
        }
        header("location: " . ROOT_URL . 'admin/edit-post.php');
        die();

    }
}
?>