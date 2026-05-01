<?php
include 'partials/header.php';


$featured_query = "SELECT * FROM posts WHERE is_featured=1";
$featured_result = mysqli_query($connection, $featured_query);
$featured = mysqli_fetch_array($featured_result);
$query = "SELECT * FROM posts ORDER BY date_time DESC LIMIT 9";
$posts = mysqli_query($connection, $query);

?>
<!-- -----------------------------close nav bar--------------------------------- -->
<?php if (mysqli_num_rows($featured_result) == 1): ?>
  <section class="featured">
    <div class="container featured_container">
      <div class="post_thumbnail">
        <img src="image/<?= $featured['thumbnail'] ?>" />
      </div>
      <div class="post_info">
        <?php
        $category_id = $featured['category_id'];
        $category_query = "SELECT * FROM categories WHERE id=$category_id";
        $category_result = mysqli_query($connection, $category_query);
        $category = mysqli_fetch_assoc($category_result);
        ?>
        <a href="<?= ROOT_URL ?>category-posts.php?id=<?= $category['id'] ?>"
          class="category_button"><?= $category['title'] ?></a>
        <h2 class="post_title"><a href="<?= ROOT_URL ?>post.php?id=<?= $featured['id'] ?>">
            <?= $featured['title'] ?>
          </a>
        </h2>
        <p class="post_body">
          <?= substr($featured['body'], 0, 600) ?>...
        </p>
        <div class="post_author">
          <?php
          $author_id = $featured['author_id'];
          $author_query = "SELECT * FROM users WHERE id=$author_id";
          $author_query = mysqli_query($connection, $author_query);
          $author = mysqli_fetch_assoc($author_query);
          ?>
          <div class="post_author-avatar">
            <img src="image/<?= $author['avatar'] ?>" />
          </div>
          <div class="post_author-info">
            <h5>By: <?= $author['firstname'] . ' ' . $author['lastname'] ?></h5>
            <small><?= date("M d, Y - H:i", strtotime($featured['date_time'])) ?></small>
          </div>
        </div>
      </div>
    </div>
  </section>
<?php endif ?>
<!-- --------------------------posts---------------------------- -->

<section class="posts <?= $featured ? '' : 'section_extra-margin' ?>">
  <div class="container posts_container">
    <?php while ($post = mysqli_fetch_assoc($posts)): ?>
      <article class="post">
        <div class="post_thumbnail">
          <img src="image/<?= $post['thumbnail'] ?>" />
        </div>
        <div class="post_info">
          <?php
          $category_id = $post['category_id'];
          $category_query = "SELECT * FROM categories WHERE id=$category_id";
          $category_result = mysqli_query($connection, $category_query);
          $category = mysqli_fetch_assoc($category_result);
          ?>
          <a href="<?= ROOT_URL ?>category-posts.php?id=<?= $category['id'] ?>"
            class="category_button"><?= $category['title'] ?></a>
          <h3 class="post_title">
            <a class="post_title"><a href="<?= ROOT_URL ?>post.php?id=<?= $post['id'] ?>">
                <?= substr($post['title'], 0, 30) ?> ...
              </a>
          </h3>
          <p class="post_body">
            <?= substr($featured['body'], 0, 200) ?>...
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

<?php
include 'partials/footer.php';
?>