<?php
require 'config/constants.php';
$username_email = $_SESSION['signin-data']['username_email'] ?? null;
$password = $_SESSION['signin-data']['password'] ?? null;
unset($_SESSION['signin-data']);
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>BlogStream | The Beautiful Blog Website</title>
  <link rel="stylesheet" href="css/style.css" />
  <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.8/css/line.css" />
  <style>
    .password_container {
      position: relative;
      display: flex;
      align-items: center;
    }

    .password_container input {
      flex: 1;
    }

    .password_toggle {
      position: absolute;
      right: 0.5rem;
      background: var(--color-primary);
      color: var(--color-white);
      border: none;
      padding: 0.2rem 0.6rem;
      border-radius: var(--card-border-radius-2);
      cursor: pointer;
      font-size: 0.8rem;
      transition: var(--transition);
    }

    .password_toggle:hover {
      background: var(--color-primary-variant);
    }
  </style>
</head>

<body>
  <section class="form_section">
    <div class="container form_section-container">
      <h2>Sign In</h2>

      <?php if (isset($_SESSION['signup-success'])): ?>
        <div class="alert_message success">
          <p>
            <?= $_SESSION['signup-success'];
            unset($_SESSION['signup-success']);
            ?>
          </p>
        </div>

      <?php elseif (isset($_SESSION['signin'])): ?>
        <div class="alert_message error">
          <p>
            <?= $_SESSION['signin'];
            unset($_SESSION['signin']);
            ?>
          </p>
        </div>

      <?php endif ?>

      <form action="<?= ROOT_URL ?>signin-logic.php" method="POST">
        <input type="text" name="username_email" placeholder="Username or Email" value="<?= $username_email ?>" />
        <div class="password_container">
          <input type="password" name="password" id="password" placeholder="Password" value="<?= $password ?>" />
          <button type="button" class="password_toggle" onclick="togglePassword('password')">Show</button>
        </div>
        <button type="submit" name="submit" class="btn">Sign In</button>
        <small>Don't have an account? <a href="signup.php">Sign Up</a></small>
      </form>
    </div>
  </section>

  <script>
    function togglePassword(fieldId) {
      const passwordField = document.getElementById(fieldId);
      const toggleButton = passwordField.nextElementSibling;

      if (passwordField.type === 'password') {
        passwordField.type = 'text';
        toggleButton.innerText = 'Hide';
      } else {
        passwordField.type = 'password';
        toggleButton.innerText = 'Show';
      }
    }
  </script>
  <script src="script/main.js"></script>
</body>

</html>