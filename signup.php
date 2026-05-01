<?php
require 'config/constants.php';
// get back form data if eny error
$firstname = $_SESSION['signup-data']['firstname'] ?? null;
$lastname = $_SESSION['signup-data']['lastname'] ?? null;
$username = $_SESSION['signup-data']['username'] ?? null;
$email = $_SESSION['signup-data']['email'] ?? null;
$createpassword = $_SESSION['signup-data']['createpassword'] ?? null;
$confirmpassword = $_SESSION['signup-data']['confirmpassword'] ?? null;
unset($_SESSION['signup-data']);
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

    .form_control.full_width {
      width: 100%;
    }

    .form_control label {
      display: block;
      margin-bottom: 0.5rem;
      color: var(--color-white);
    }

    input[type="file"] {
      width: 100%;
      padding: 0.8rem 1.4rem;
      background-color: var(--color-gray-900);
      border-radius: var(--card-border-radius-2);
      color: var(--color-white);
      cursor: pointer;
    }
  </style>
</head>

<body>
  <section class="form_section">
    <div class="container form_section-container">
      <h2>Sign Up</h2>
      <?php if (isset($_SESSION['signup'])): ?>
        <div class="alert_message error">
          <p>
            <?= $_SESSION['signup'];
            unset($_SESSION['signup']);
            ?>
          </p>
        </div>
      <?php endif ?>

      <form action="<?= ROOT_URL ?>signup-logic.php" method="post" enctype="multipart/form-data">
        <input type="text" name="firstname" value="<?= $firstname ?>" placeholder="First Name" />
        <input type="text" name="lastname" placeholder="Last Name" value="<?= $lastname ?>" />
        <input type="text" name="username" placeholder="Username" value="<?= $username ?>" />
        <input type="email" name="email" placeholder="Email" value="<?= $email ?>" />

        <div class="password_container">
          <input type="password" name="createpassword" id="createpassword" placeholder="Create Password"
            value="<?= $createpassword ?>" />
          <button type="button" class="password_toggle" onclick="togglePassword('createpassword')">Show</button>
        </div>
        <div class="password_container">
          <input type="password" name="confirmpassword" id="confirmpassword" placeholder="Confirm Password"
            value="<?= $confirmpassword ?>" />
          <button type="button" class="password_toggle" onclick="togglePassword('confirmpassword')">Show</button>
        </div>

        <div class="form_control full_width">
          <label for="avatar">User Avatar</label>
          <input type="file" name="avatar" id="avatar" />
        </div>
        <button type="submit" name="submit" class="btn">Sign Up</button>
        <small>Already have an account? <a href="signin.php">Sign In</a></small>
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
</body>

</html>