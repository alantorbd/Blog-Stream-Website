<?php
require 'config/database.php';


if (isset($_SESSION['user-id']) && isset($_POST['post_id'], $_POST['action'])) {
    $user_id = $_SESSION['user-id'];
    $post_id = (int) $_POST['post_id'];

    if ($_POST['action'] === 'like') {
        mysqli_query($connection, "INSERT IGNORE INTO likes (user_id, post_id) VALUES ($user_id, $post_id)");


    } else {
        mysqli_query($connection, "DELETE FROM likes WHERE user_id=$user_id AND post_id=$post_id");
    }

    $result = mysqli_query($connection, "SELECT COUNT(*) AS total FROM likes WHERE post_id=$post_id");
    $data = mysqli_fetch_assoc($result);
    echo $data['total'];
}
