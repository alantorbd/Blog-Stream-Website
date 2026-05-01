<?php
require 'config/database.php';
$uid = filter_var($_SESSION['user-id'], FILTER_SANITIZE_NUMBER_INT);
$pid = filter_var($_GET['id'], FILTER_SANITIZE_NUMBER_INT);



// Get current user avatar
if (isset($_SESSION['user-id'])) {
    $id = filter_var($_SESSION['user-id'], FILTER_SANITIZE_NUMBER_INT);
    $query = "SELECT avatar FROM users WHERE id=$id";
    $result = mysqli_query($connection, $query);
    $avatar = mysqli_fetch_assoc($result);
}

// Get post
if (isset($_GET['id'])) {
    $post_id = filter_var($_GET['id'], FILTER_SANITIZE_NUMBER_INT);
    $query = "SELECT * FROM posts WHERE id=$post_id";
    $result = mysqli_query($connection, $query);
    $post = mysqli_fetch_assoc($result);

    // Like count
    $like_query = "SELECT COUNT(*) AS total_likes FROM likes WHERE post_id=$post_id";
    $like_result = mysqli_query($connection, $like_query);
    $like_data = mysqli_fetch_assoc($like_result);

    // Comments
    $comment_query = "SELECT c.comment, c.date_time, u.firstname, u.lastname, u.avatar 
                    FROM comments c JOIN users u ON c.user_id = u.id 
                    WHERE c.post_id = $post_id ORDER BY c.date_time DESC";
    $comments = mysqli_query($connection, $comment_query);
} else {
    header('Location: ' . ROOT_URL . 'blog.php');
    exit;
}

// New comment submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['comment'])) {
    if (!empty($_POST['comment']) && isset($_SESSION['user-id'])) {
        $user_id = $_SESSION['user-id'];
        $comment = mysqli_real_escape_string($connection, $_POST['comment']);
        $insert_query = "INSERT INTO comments (user_id, post_id, comment, date_time) 
                     VALUES ($user_id, $post_id, '$comment', NOW())";
        mysqli_query($connection, $insert_query);
        header("Location:post.php?id=$post_id");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= $post['title'] ?> | Bloging & Earning</title>
    <link rel="shortcut icon" href="logo/logo1.png" type="image/x-icon">
    <link rel="stylesheet" href="css/style.css" />
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.8/css/line.css" />
    <style>
        .post_actions {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            margin: 1.5rem 0;
            color: var(--color-gray-200);
            padding: 1rem 0;
            border-top: 1px solid var(--color-gray-700);
            border-bottom: 1px solid var(--color-gray-700);
        }

        .post_actions .action {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
            transition: var(--transition);
        }

        .post_actions .action:hover {
            color: var(--color-primary);
        }

        .post_actions .action.liked {
            color: limegreen;
        }

        .comment_section {
            margin-top: 2rem;
        }

        .comment_form {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .comment_form textarea {
            height: 100px;
            border: 1px solid rgb(190, 178, 178);
        }

        .comments_list .comment {
            display: flex;
            gap: 1.5rem;
            margin-bottom: 1.5rem;
            background: var(--color-gray-700);
            padding: 1.5rem;
            border-radius: var(--card-border-radius-3);
        }

        .comment_avatar {
            width: 4rem;
            height: 4rem;
            border-radius: 50%;
            overflow: hidden;
            flex-shrink: 0;
            border: 3px solid var(--color-primary);
        }

        .comment_details h5 {
            color: var(--color-white);
            margin-bottom: 0.5rem;
        }

        .comment_details small {
            color: var(--color-gray-300);
            margin-bottom: 0.75rem;
            display: inline-block;
        }
    </style>
</head>

<body>
    <nav>
        <div class="container nav_container">
            <a href="<?= ROOT_URL ?>index.php" class="nav_log" style="font-style:2rem;">Bloging & Earning</a>
            <ul class="nav_items">
                <li><a href="<?= ROOT_URL ?>blog.php">Blog</a></li>
                <li><a href="<?= ROOT_URL ?>about.php">About</a></li>
                <li><a href="<?= ROOT_URL ?>services.php">Services</a></li>
                <li><a href="<?= ROOT_URL ?>contact.php">Contact</a></li>
                <?php if (isset($_SESSION['user-id'])): ?>
                    <li class="nav_profile">
                        <div class="avatar">
                            <img src="<?= ROOT_URL . 'image/' . $avatar['avatar'] ?>" alt="" />
                        </div>
                        <ul>
                            <li><a href="<?= ROOT_URL ?>admin/profile.php">Profile</a></li>
                            <li><a href="<?= ROOT_URL ?>admin/index.php">Dashboard</a></li>
                            <li><a href="<?= ROOT_URL ?>logout.php">Logout</a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li><a href="<?= ROOT_URL ?>signin.php">Sign in</a></li>
                <?php endif ?>
            </ul>
            <button id="open_nav-btn"><i class="uil uil-bars"></i></button>
            <button id="close_nav-btn"><i class="uil uil-multiply"></i></button>
        </div>
    </nav>