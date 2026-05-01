<?php
include 'partials/header.php';
if (isset($_GET['id'])) {
  $id = filter_var($_GET['id'], FILTER_SANITIZE_NUMBER_INT);
  $query = "SELECT * FROM posts WHERE category_id=$id ORDER BY date_time DESC";
  $posts = mysqli_query($connection, $query);


} else {
  header('location: ' . ROOT_URL . 'blog.php');
  die();
}
?>
<header class="category_title">
  <?php
  $category_query = "SELECT * FROM categories WHERE id=$id";
  $category_result = mysqli_query($connection, $category_query);
  $category = mysqli_fetch_assoc($category_result);
  ?>
  <h2><?= $category['title'] ?></h2>
</header>
<!-- --------------------------posts---------------------------- -->
<?php if (mysqli_num_rows($posts) > 0): ?>
  <section class="posts">
    <div class="container posts_container">
      <?php while ($post = mysqli_fetch_assoc($posts)): ?>
        <article class="post">
          <div class="post_thumbnail">
            <img src="image/<?= $post['thumbnail'] ?>" />
          </div>
          <div class="post_info">

            <!-- <a href="<?= ROOT_URL ?>category-posts.php?id=<?= $category['id'] ?>"
            class="category_button"><?= $category['title'] ?></a> -->
            <h3 class="post_title">
              <a class="post_title"><a href="<?= ROOT_URL ?>post.php?id=<?= $post['id'] ?>">
                  <?= substr($post['title'], 0, 30) ?> ...
                </a>
            </h3>
            <p class="post_body">
              <?= substr($post['body'], 0, 200) ?>...
            </p>
            <div class="post_author">
              <?php
              $author_id = $post['author_id'];
              $author_query = "SELECT * FROM users WHERE id=$author_id";
              $author_query = mysqli_query($connection, $author_query);
              $author = mysqli_fetch_assoc($author_query);
              ?>
              <div class="post_author-avatar">
                <img src="image/<?= $author['avatar'] ?>" alt="" />
              </div>
              <div class="bost_author-info">
                <h5>By: <?= $author['firstname'] . ' ' . $author['lastname'] ?></h5>
                <small><?= date("M d, Y - H:i", strtotime($post['date_time'])) ?></small>
              </div>
            </div>
          </div>
        </article>
      <?php endwhile ?>

    </div>
  </section>
<?php else: ?>

  <div class="alert_message error lg">
    <p>No posts found for this category.</p>
  </div>
<?php endif ?>
<section class="category_buttons">
  <div class="container category_buttons-container">
    <?php
    $category_query = "SELECT * FROM categories";
    $category_result = mysqli_query($connection, $category_query);

    ?>
    <?php while ($category = mysqli_fetch_assoc($category_result)): ?>
      <a href="<?= ROOT_URL ?>category-posts.php?id=<?= $category['id'] ?> title=<?= $category['title'] ?>"
        class="category_button"><?= $category['title'] ?></a>
    <?php endwhile ?>
  </div>
</section>
<?php include 'partials/footer.php' ?>