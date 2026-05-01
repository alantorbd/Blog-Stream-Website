<?php
require '../config/database.php';

if (isset($_SESSION['user-id'])) {
    $id = filter_var($_SESSION['user-id'], FILTER_SANITIZE_NUMBER_INT);

    $query = "SELECT * FROM users WHERE id = $id";
    $result = mysqli_query($connection, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        $avatar = $user['avatar'];
        $username = $user['username'];
        $email = $user['email'];
        $fname = $user['firstname'];
        $lname = $user['lastname'];
        $is_admin = $user['is_admin'];
    } else {

        $avatar = $username = $email = null;
    }

}
//check login status
if (!isset($_SESSION['user-id'])) {
    header('location: ' . ROOT_URL . 'signin.php');
    die();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Bloging & Earning | The Beautiful Blog Website</title>
    <link rel="stylesheet" href="../css/style.css" />
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.8/css/line.css" />
    <link rel="stylesheet" href="../css/pass.css">
    <link rel="shortcut icon" href="../logo/logo1.png" type="image/x-icon">
    <style>
        /* Additional styles for profile page */
        .dashboard_container {
            margin-top: 6rem;
            margin-bottom: 4rem;
            /* Sidebar and main content er moddhe faka toiri kora hoiche */
            gap: 2rem;
            background: transparent;
            padding: 0;
        }

        .sidebar_profile {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1rem;
            padding: 2rem;
            background: var(--color-gray-900);
            border-radius: var(--card-border-radius-4);
            margin-bottom: 2rem;
        }

        .sidebar_avatar {
            width: 10rem;
            height: 10rem;
            border-radius: 50%;
            overflow: hidden;
            border: 0.5rem solid var(--color-primary);
        }

        .sidebar_profile h4 {
            margin-top: 1rem;
            color: var(--color-white);
        }

        .sidebar_profile p {
            color: var(--color-gray-200);
            font-size: 0.9rem;
        }

        .personal_info,
        .earnings_info,
        .recent_posts {
            background: var(--color-gray-900);
            padding: 2rem;
            border-radius: var(--card-border-radius-3);
            margin-bottom: 2rem;
        }

        .personal_info h3,
        .earnings_info h3,
        .recent_posts h3 {
            color: var(--color-white);
            margin-bottom: 1.5rem;
        }

        .info_grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
        }

        .info_grid p {
            background: var(--color-bg);
            padding: 1rem;
            border-radius: var(--card-border-radius-2);
            color: var(--color-gray-200);
        }

        .info_grid p strong {
            color: var(--color-white);
            display: block;
            margin-bottom: 0.5rem;
        }

        .earnings_content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 2rem;
        }

        .earnings_amount {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--color-green);
        }

        .posts_container {
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
        }

        .posts {
            width: 50vw;
            background-color: var(--color-bg);
            padding-top: 20px;
            padding-bottom: 20px;
        }

        .posts_container {}
    </style>
</head>

<body>
    <nav>
        <div class="container nav_container">
            <a href="<?= ROOT_URL ?>index.php" class="nav_log" style="font-size:1rem;">Bloging & Earning</a>
            <ul class="nav_items">
                <li><a href="<?= ROOT_URL ?>blog.php">Blog</a></li>
                <li><a href="<?= ROOT_URL ?>about.php">About</a></li>
                <li><a href="<?= ROOT_URL ?>services.php">Services</a></li>
                <li><a href="<?= ROOT_URL ?>contact.php">Contact</a></li>
                <li class="nav_profile">
                    <div class="avatar">
                        <img src="<?= ROOT_URL . 'image/' . $avatar ?>" alt="User Avatar" />
                    </div>
                    <ul>
                        <li><a href="<?= ROOT_URL ?>admin/profile.php">Profile</a></li>
                        <li><a href="<?= ROOT_URL ?>admin/index.php">Dashboard</a></li>
                        <li><a href="<?= ROOT_URL ?>logout.php">Logout</a></li>
                    </ul>
                </li>
            </ul>
            <button id="open_nav-btn"><i class="uil uil-bars"></i></button>
            <button id="close_nav-btn"><i class="uil uil-multiply"></i></button>
        </div>
    </nav>