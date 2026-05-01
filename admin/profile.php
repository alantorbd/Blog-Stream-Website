<!-- ----------------------------- End of Nav Bar -------------------------------->
<?php include 'partials/profile_header.php';
$query = "SELECT * FROM posts where author_id= $id ORDER BY date_time DESC";
$posts = mysqli_query($connection, $query);
?>
<section class="dashboard">
  <div class="container dashboard_container">
    <aside>
      <div class="sidebar_profile">
        <div class="sidebar_avatar">
          <img src="<?= ROOT_URL . 'image/' . $avatar ?>" alt="User Avatar" />
        </div>
        <h4><?php echo $username; ?></h4>
        <p><?= $is_admin ? 'Admin' : 'Author' ?></p>
      </div>
    </aside>
    <main>
      <div class="personal_info">
        <h3>Personal Information</h3>
        <div class="info_grid">
          <p><strong>Name:</strong> <?= $fname ?> <?= $lname ?></p>
          <p><strong>Email:</strong> <?= $email ?></p>
          <p><strong>Phone:</strong> +880 123 456789</p>
          <p><strong>Address:</strong> Dhaka, Bangladesh</p>
        </div>
      </div>

      <div class="earnings_info">
        <h3>Account Balance</h3>
        <div class="earnings_content">
          <p class="earnings_amount">&#x09F3
            <?php
            $earnings_query = "SELECT SUM(amount) AS total_earnings FROM earnings WHERE user_id=" . $id;
            $earnings_result = mysqli_query($connection, $earnings_query);
            $earnings_data = mysqli_fetch_assoc($earnings_result);
            echo number_format($earnings_data['total_earnings'], 2);
            ?>
          </p>
          <a href="#" class="btn danger">Withdraw</a>
        </div>
      </div>

      <div class="recent_posts">
        <h3>Recent Posts</h3>
        <section class="posts">
          <div class="container posts_container">
            <?php if (mysqli_num_rows($posts) == 0): ?>
              <p class="empty">No posts found</p> ?>
            <?php else: ?>
              <?php while ($post = mysqli_fetch_assoc($posts)): ?>
                <article class="post">
                  <div class="post_thumbnail">
                    <img src="../image/<?= $post['thumbnail'] ?>" />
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
                      <a href="<?= ROOT_URL ?>post.php?id=<?= $post['id'] ?>"><?= $post['title'] ?></a>
                    </h3>
                    <p class="post_body">
                      <?= substr($post['body'], 0, 100) ?>...
                    </p>
                    <div class="post_author">
                      <?php
                      $author_id = $post['author_id'];
                      $author_query = "SELECT * FROM users WHERE id=$author_id";
                      $author_query = mysqli_query($connection, $author_query);
                      $author = mysqli_fetch_assoc($author_query);
                      ?>
                      <div class="post_author-avatar">
                        <img src="../image/<?= $author['avatar'] ?>" alt="" />
                      </div>
                      <div class="bost_author-info">
                        <h5>By: <?= $author['username'] ?></h5>
                        <small><?= date("M d, Y - H:i", strtotime($post['date_time'])) ?></small>
                      </div>
                    </div>

                  </div>
                </article>
              <?php endwhile; ?>
            <?php endif ?>
          </div>
        </section>
      </div>
    </main>
  </div>
</section>

<footer>
  <div class="footer_socials">
    <a href="#"><i class="uil uil-youtube"></i></a>
    <a href="#"><i class="uil uil-twitter"></i></a>
    <a href="#"><i class="uil uil-whatsapp"></i></a>
    <a href="#"><i class="uil uil-telegram"></i></a>
    <a href="#"><i class="uil uil-linkedin"></i></a>
    <a href="#"><i class="uil uil-facebook"></i></a>
  </div>
  <div class="container footer_container">
    <article>
      <h4>Categories</h4>
      <ul>
        <li><a href="#">Business</a></li>
        <li><a href="#">Investment</a></li>
        <li><a href="#">Entertainment</a></li>
        <li><a href="#">Weather</a></li>
        <li><a href="#">Sports</a></li>
      </ul>
    </article>
    <article>
      <h4>Supports</h4>
      <ul>
        <li><a href="#">Online Support</a></li>
        <li><a href="#">Call Numbers</a></li>
        <li><a href="#">Emails</a></li>
        <li><a href="#">Social Supports</a></li>
        <li><a href="#">Location</a></li>
      </ul>
    </article>
    <article>
      <h4>Blogs</h4>
      <ul>
        <li><a href="#">Safety</a></li>
        <li><a href="#">Repair</a></li>
        <li><a href="#">Recent</a></li>
        <li><a href="#">Popular</a></li>
        <li><a href="#">Categories</a></li>
      </ul>
    </article>
    <article>
      <h4>Links</h4>
      <ul>
        <li><a href="index.html">Home</a></li>
        <li><a href="#">About</a></li>
        <li><a href="#">Contact</a></li>
        <li><a href="#">Blog</a></li>
      </ul>
    </article>
  </div>
  <div class="footer_copyright">
    <small>Copyright &copy; 2024 AL ANTOR WEBSITES</small>
  </div>
</footer>

<script>
  // Placeholder for any future JS functionality
</script>
</body>

</html>