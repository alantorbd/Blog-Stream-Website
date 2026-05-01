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
    <title>Bloging & Earning| The Beautiful Blog Website</title>
    <link rel="shortcut icon" href="logo/logo1.png" type="image/x-icon">
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.8/css/line.css" />

    <link rel="stylesheet" href="css/style.css" />
    <style>
        :root {
            --main-color: #6f6af8;
            --main-light: hsl(242, 91%, 69%, 18%);
            --color-primary: #6f6af8;
            --color-primary-light: hsl(242, 91%, 69%, 18%);
            --color-primary-variant: #5854c7;
            --color-red: #da0f3f;
            --color-red-light: hsl(346, 87%, 46%, 15%);
            --color-green: #00c476;
            --color-green-light: hsl(156, 100%, 38%, 15%);
            --color-gray-900: #1e1e66;
            --color-gray-700: #2d2b7c;
            --color-gray-300: rgba(242, 242, 254, 0.3);
            --color-gray-200: rgba(242, 242, 254, 0.7);
            --color-white: #f2f2fe;
            --color-bg: #0f0f3e;
            --gradient-highlight: linear-gradient(90deg, var(--color-primary), var(--color-red));
            --box-shadow: 0 10px 25px rgba(0, 0, 0, 0.5), 0 0 20px var(--color-primary-light);
            --hover-shadow: 0 10px 30px rgba(111, 106, 248, 0.6);
        }

        .contact-section {
            padding: 100px 20px;
            background: var(--color-bg);
            color: var(--color-white);
            text-align: center;
            position: relative;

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

        .contact-section .heading h2 {
            font-size: 2.5rem;
            margin-bottom: 20px;

            color: white;

        }

        .contact-section .heading p {
            font-size: 1.2rem;
            color: var(--color-gray-200);
            margin-bottom: 50px;
        }

        .contact-content {
            display: flex;
            flex-wrap: wrap;
            gap: 50px;
            justify-content: center;

        }

        .contact-info {
            flex: 1 1 40%;
        }

        .contact-info .info-card {
            display: flex;
            align-items: center;
            background: var(--color-gray-700);
            padding: 20px;
            border-radius: 10px;
            box-shadow: var(--box-shadow);
            margin-bottom: 20px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .contact-info .info-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--hover-shadow);
        }

        .contact-info .info-card i {
            font-size: 2rem;
            color: var(--color-primary);
            margin-right: 20px;
        }

        .contact-info .info-card h4 {
            font-size: 1.5rem;
            color: var(--color-white);
        }

        .contact-info .info-card p {
            font-size: 1rem;
            color: var(--color-gray-200);
        }

        .contact-form {
            flex: 1 1 50%;
            background: var(--color-gray-900);
            padding: 30px;
            border-radius: 10px;
            box-shadow: var(--box-shadow);
        }

        .contact-form .form-group {
            margin-bottom: 20px;
        }

        .contact-form input,
        .contact-form textarea {
            width: 100%;
            padding: 15px;
            font-size: 1rem;
            border: none;
            border-radius: 5px;
            background: var(--color-gray-700);
            color: var(--color-white);
            outline: none;
            transition: all 0.3s ease;
        }

        .contact-form input:focus,
        .contact-form textarea:focus {
            box-shadow: 0 0 5px var(--color-primary);
        }

        .contact-form textarea {
            resize: none;
        }

        .contact-form .cta-button {
            display: inline-block;
            padding: 12px 30px;
            background: var(--gradient-highlight);
            color: var(--color-white);
            border: none;
            border-radius: 50px;
            font-size: 1rem;
            font-weight: bold;
            text-transform: uppercase;
            box-shadow: var(--hover-shadow);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .contact-form .cta-button:hover {
            transform: scale(1.05);
            box-shadow: 0 15px 40px rgba(218, 15, 63, 0.9);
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