<?php
require 'config/database.php';

//fetch curernt user from database
if (isset($_SESSION['user-id'])) {
    $id = filter_var($_SESSION['user-id'], FILTER_SANITIZE_NUMBER_INT);
    $query = "SELECT avatar FROM users WHERE id=$id";
    $result = mysqli_query($connection, $query);
    $avatar = mysqli_fetch_assoc($result);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Bloging & Earning | The Beautiful Blog Website</title>
    <link rel="shortcut icon" href="logo/logo1.png" type="image/x-icon">
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.8/css/line.css" />

    <link rel="stylesheet" href="css/style.css" />
    <style>
        :root {
            --main-color: #6f6af8;
            --main-light: hsl(242, 91%, 69%, 18%);
            --gradient-primary: linear-gradient(90deg, var(--color-primary), var(--color-primary-variant));
            --shadow-glow: 0 8px 15px rgba(111, 106, 248, 0.7);
            --ient-highlight: linear-gradient(90deg, var(--color-primary), var(--color-red));
            --button-hover: 0 10px 20px rgba(218, 15, 63, 0.7);
            --shadow-intense: 0 12px 25px rgba(0, 0, 0, 0.7), 0 0 20px var(--color-primary-light);
        }

        .about-section {
            padding: 100px 20px;
            background: var(--color-bg);
            color: var(--color-white);
            border-radius: 10px;
            box-shadow: var(--shadow-intense);
        }

        .heading {
            background: linear-gradient(135deg, var(--main-color), var(--main-light));
            padding: 20px 0 20px 0;
            margin-bottom: 85px;
            margin-top: -76px;
            width: 100vw;
            margin-left: -20%;
            padding-top: 40px;
        }


        .about-section .heading h2 {
            font-size: 2.5rem;
            color: var(--color-white);
            color: rgb(255, 255, 255);
            text-align: center;
            margin-bottom: 15px;

            position: relative;
        }


        .about-section .heading p {
            font-size: 1rem;
            text-align: center;
            margin-bottom: 50px;
            color: var(--color-gray-200);
        }

        .about-content-wrapper {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 40px;
        }

        .about-left {
            flex: 1 1 50%;
            color: var(--color-gray-200);
            padding-right: 20px;
        }

        .about-left h3 {
            font-size: 2rem;
            margin-bottom: 15px;
            color: var(--color-primary);
        }

        .about-left p {
            line-height: 1.8;
            margin-bottom: 20px;
        }

        .about-left .cta-button {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 30px;
            font-size: 1rem;
            background: var(--gradient-highlight);
            color: var(--color-white);
            border: none;
            border-radius: 50px;
            text-transform: uppercase;
            font-weight: bold;
            box-shadow: var(--button-hover);
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .about-left .cta-button:hover {
            transform: scale(1.1);
            box-shadow: 0 15px 30px rgba(218, 15, 63, 0.9);
        }

        .about-right {
            flex: 1 1 45%;
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            align-items: flex-start;
        }

        .about-right .about-image {
            flex: 1 1 100%;
            text-align: center;
        }

        .about-right .about-image img {
            max-width: 100%;
            border-radius: 10px;
            box-shadow: var(--shadow-intense);
            transition: transform 0.3s ease;
        }

        .about-right .about-image img:hover {
            transform: scale(1.05);
        }

        .stat-card {
            flex: 1 1 45%;
            background: var(--color-gray-700);
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            box-shadow: var(--shadow-intense);
            color: var(--color-white);
            transition: .5s;
        }

        .stat-card h3 {
            font-size: 2.5rem;
            margin-bottom: 10px;
            color: var(--color-primary);
        }

        .values-section {
            margin-top: 60px;
            text-align: center;
        }

        .values-section h3 {
            font-size: 2.5rem;
            margin-bottom: 30px;
            color: var(--color-primary);
        }

        .values-grid {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 20px;
        }

        .value-card {
            flex: 1 1 30%;
            background: var(--color-gray-700);
            padding: 20px;
            border-radius: 10px;
            box-shadow: var(--shadow-intense);
            color: var(--color-gray-200);
            text-align: center;
            transition: transform 0.3s ease;
        }

        .value-card i {
            font-size: 2.5rem;
            color: var(--color-primary);
            margin-bottom: 15px;
        }

        .value-card h4 {
            font-size: 1.5rem;
            color: var(--color-primary-light);
            margin-bottom: 10px;
        }

        .value-card:hover,
        .stat-card:hover {
            transform: scale(1.05);
            box-shadow: var(--button-hover);
        }
    </style>
</head>

<body>
    <nav>
        <div class="container nav_container">
            <a href="<?= ROOT_URL ?>index.php" class="nav_log">Bloging & Earning</a>
            <ul class="nav_items">
                <li><a href="<?= ROOT_URL ?>blog.php">Blog</a></li>
                <!-- equivalent < php echo ROOT_URL > -->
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
                    <li><a href="<?= ROOT_URL ?>signin.php">Signin</a></li>
                <?php endif ?>
            </ul>
            <button id="open_nav-btn"><i class="uil uil-bars"></i></button>
            <button id="close_nav-btn"><i class="uil uil-multiply"></i></button>
        </div>
    </nav>