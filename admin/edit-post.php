<?php include 'partials/header.php';

$category_query = "SELECT * FROM categories";
$categories = mysqli_query($connection, $category_query);

if (isset($_GET['id'])) {
  $id = filter_var($_GET['id'], FILTER_SANITIZE_NUMBER_INT);
  $query = "SELECT * FROM posts WHERE id=$id";
  $result = mysqli_query($connection, $query);
  $post = mysqli_fetch_assoc($result);
  $title = $post["title"];
  $body = $post["body"];
  $category = $post["category"];
  $is_featured = $post["is_featured"];
} else {
  header("location: " . ROOT_URL . "admin/");
  die();
}


?>
<!-- ===============End of Nav==================== -->
<section class="form_section">
  <div class="container form_section-container">
    <h2>Edit Post</h2>
    <?php if (isset($_SESSION['edit-post'])): ?>
      <div class="alert_message error">
        <p><?= $_SESSION['edit-post'];
        unset($_SESSION['edit-post']);
        ?></p>
      </div>
    <?php endif; ?>
    <form action="<?= ROOT_URL ?>admin/edit-post-logic.php" method="post" enctype="multipart/form-data">
      <input type="hidden" name="id" value="<?= $post['id'] ?>">
      <input type="text" name="title" value="<?= $title ?>" placeholder="Title" />
      <select name="category" id="">
        <?php while ($category = mysqli_fetch_assoc($categories)): ?>
          <option value="<?= $category['id'] ?>" <?= ($category['id'] == $category) ? 'selected' : '' ?>>
            <?= $category['title'] ?>
          </option>
        <?php endwhile ?>
      </select>
      <textarea name=" body" id="" rows="10" placeholder="Description"><?= $body ?></textarea>
      <div class="form_control inline">
        <input type="checkbox" name="is_featured" value="1" <?= ($is_featured) ? 'checked' : '' ?> id="is_featured" />
        <label for="is_featured">Featured</label>
      </div>

      <button type="submit" name="submit" class="btn">Update Post</button>
    </form>
  </div>
</section>

<?php include '../partials/footer.php'; ?>