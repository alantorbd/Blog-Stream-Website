<?php include 'partials/header.php';
//fetch categories

$query = "SELECT * FROM categories";
$categories = mysqli_query($connection, $query);
$title = $_SESSION['add-post-data']['title'] ?? null;
$body = $_SESSION['add-post-data']['body'] ?? null;
unset($_SESSION['add-post-data']);


?>
<!-- ===============End of Nav==================== -->
<section class="form_section" style="margin:100px 0 200px 0">
  <div class="container form_section-container">
    <h2>Add Post</h2>
    <?php if (isset($_SESSION['add-post'])): ?>
      <div class="alert_message error">
        <p><?= $_SESSION['add-post'] ?></p>
        <?php unset($_SESSION['add-post']); ?>
      </div>
    <?php endif; ?>
    <form action="<?= ROOT_URL ?>admin/add-post-logic.php" enctype="multipart/form-data" method="post">
      <input type="text" name="title" value="<?= $title ?>" placeholder="Title" />
      <select name="category" id="">
        <?php while ($category = mysqli_fetch_assoc($categories)): ?>
          <option value="<?= $category['id'] ?>"><?= $category['title'] ?></option>
        <?php endwhile ?>
      </select>
      <textarea name="body" id="" rows="10" placeholder="Description"><?= $body ?></textarea>
      <?php if (isset($_SESSION['user_is_admin'])): ?>
        <div class="form_control inline" style="display:flex;align-items: center;gap:7px;">
          <input type="checkbox" value="1" name="is_featured" checked id="is_featured"
            style="display: block; position:relative;  top:-50%" />
          <label for="is_featured" style="display: block;position:relative;  bottom:-5px">Featured</label>
        </div>
      <?php endif ?>
      <div class="form_control">
        <label for="thumbnail">Add Thumbnail</label>
        <input type="file" name="thumbnail" id="thumbnail" />
      </div>
      <button type="submit" name="submit" class="btn">Add Post</button>
    </form>
  </div>
</section>

<?php include '../partials/footer.php'; ?>