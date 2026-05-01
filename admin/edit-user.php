<?php include 'partials/header.php';
session_start();

if (isset($_GET['id'])) {
  $id = filter_var($_GET['id'], FILTER_SANITIZE_NUMBER_INT);
  $_SESSION['edit-id'] = $id;
  $query = "SELECT * FROM users WHERE id=$id";
  $result = mysqli_query($connection, $query);
  $user = mysqli_fetch_assoc($result);
} else {
  header('location: ' . ROOT_URL . 'admin/manage-users.php');
  die();
}
?>
<!-- ===============End of Nav==================== -->
<section class="form_section">
  <div class="container form_section-container">
    <h2>Edit User</h2>

    <form action="<?= ROOT_URL ?>admin/edit-user-logic.php" method="post">
      <input type=" text" name="firstname" value="<?= $user['firstname'] ?> " placeholder="First Name" />
      <input type="text" name="lastname" value="<?= $user['lastname'] ?> " placeholder="Last Name" />

      <select name="userrole">
        <option value="0" <?php if ($user['is_admin'] == 0) {
          echo 'selected';
        } ?>>Author</option>
        <option value="1" <?php if ($user['is_admin'] == 1) {
          echo 'selected';
        } ?>>Admin</option>
      </select>

      <button type="submit" name="submit" class="btn">Update User</button>

    </form>
  </div>
</section>

<?php include '../partials/footer.php'; ?>