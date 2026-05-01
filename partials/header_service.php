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
      --accent-color: #da0f3f;
      --background-dark: #0f0f3e;
      --card-background-dark: #1e1e66;
      --card-hover-shadow: rgba(111, 106, 248, 0.6);
      --text-light: rgba(242, 242, 254, 0.7);
      --content-width-lg: 74%;
      --content-width-md: 88%;
      --transition-effect: all 300ms ease;
      --rounded-corners: 0.5rem;
    }



    .main-header {
      margin-top: 70px;
      background: linear-gradient(135deg, var(--main-color), var(--main-light));
      text-align: center;
      padding: 3rem 1rem;
      color: white;
    }

    .main-header h1 {
      font-size: 2.5rem;
      margin-bottom: 1rem;
    }

    .main-header p {
      font-size: 1.2rem;
    }

    .content-wrapper {
      width: var(--content-width-lg);
      max-width: 1200px;
      margin: 0 auto;
      padding: 2rem 1rem;
    }

    .service-section {
      margin-bottom: 2rem;
      width: 100%;
    }

    .service-section-title {
      font-size: 2rem;
      color: var(--main-color);
      margin-bottom: 1rem;
    }

    .service-cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 1.5rem;
    }

    .service-card {

      background: var(--card-background-dark);
      padding: 1.5rem;
      border-radius: var(--rounded-corners);
      transition: transform 0.3s, box-shadow 0.3s;
    }

    .service-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 12px 24px var(--card-hover-shadow);
    }

    .service-card h3 {
      color: var(--main-color);
      margin-bottom: 1rem;
      font-size: 1.5rem;
    }

    .service-card p {
      font-size: 1rem;
      color: #ddd;
      margin-bottom: 1.5rem;
    }

    .service-card a {
      display: inline-block;
      background: var(--main-color);
      color: white;
      padding: 0.5rem 1rem;
      border-radius: var(--rounded-corners);
      text-decoration: none;
      transition: background 0.3s;
    }

    .service-card a:hover {
      background: var(--accent-color);
    }

    @media (max-width: 768px) {
      .main-header h1 {
        font-size: 2rem;
      }

      .content-wrapper {
        width: var(--content-width-md);
      }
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