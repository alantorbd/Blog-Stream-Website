<?php include 'partials/header.php';


$firstname = $_SESSION['add-user-data']['firstname'] ?? null;
$lastname = $_SESSION['add-user-data']['lastname'] ?? null;
$username = $_SESSION['add-user-data']['username'] ?? null;
$email = $_SESSION['add-user-data']['email'] ?? null;
$createpassword = $_SESSION['add-user-data']['createpassword'] ?? null;
$confirmpassword = $_SESSION['add-user-data']['confirmpassword'] ?? null;
$userrole = $_SESSION['add-user-data']['userrole'] ?? null;
unset($_SESSION['add-user-data']);

?>
<!-- ===============End of Nav==================== -->
<section class="form_section" style="margin: 100px 0 40px 0;">
  <div class="container form_section-container">
    <h2>Add User</h2>

    <?php if (isset($_SESSION['add-user'])): ?>
      <div class="alert_message error">
        <p>
          <?= $_SESSION['add-user'];
          unset($_SESSION['add-user']);
          ?>
        </p>
      </div>
    <?php endif ?>

    <form action="<?= ROOT_URL ?>admin/add-user-logic.php" enctype="multipart/form-data" method="post">
      <input type="text" name="firstname" value="<?= $firstname ?>" placeholder="First Name" />
      <input type="text" name="lastname" value="<?= $lastname ?>" placeholder="Last Name" />
      <input type="text" name="username" value="<?= $username ?>" placeholder="Username" />
      <input type="email" name="email" value="<?= $email ?>" placeholder="Email" />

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

      <select name="userrole" value="<?= $userrole ?>">
        <option value="0">Author</option>
        <option value="1">Admin</option>
      </select>

      <div class="form_control full_width">
        <label for="avatar">User Avatar</label>
        <input type="file" name="avatar" id="avatar" required />
      </div>
      <button type="submit" name="submit" class="btn">Add User</button>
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

<?php include '../partials/footer.php'; ?>