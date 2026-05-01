<?php include 'partials/header_post.php'; ?>

<section class="singlepost">
  <div class="container singlepost_container">
    <h2><?= $post['title'] ?></h2>
    <div class="post_author">
      <?php
      $author_id = $post['author_id'];
      $author_query = "SELECT * FROM users WHERE id=$author_id";
      $author_result = mysqli_query($connection, $author_query);
      $author = mysqli_fetch_assoc($author_result);
      ?>
      <div class="post_author-avatar">
        <img src="image/<?= $author['avatar'] ?>" alt="" />
      </div>
      <div class="bost_author-info">
        <h5>By: <?= $author['firstname'] . ' ' . $author['lastname'] ?></h5>
        <small><?= date("M d, Y - H:i", strtotime($post['date_time'])) ?></small>
      </div>
    </div>
    <div class="singlepost_thumbnail">
      <img src="image/<?= $post['thumbnail'] ?>" alt="" />
    </div>
    <p><?= nl2br($post['body']) ?></p>

    <!-- Like and Comment section -->
    <div class="post_actions">
      <div class="action like_button<?= isset($_SESSION['user-id']) ? ' liked' : '' ?>" data-post="<?= $post_id ?>">
        <i class="uil uil-thumbs-up"></i>
        <span class="count"><?= $like_data['total_likes'] ?? 0 ?></span>
      </div>
      <div class="action">
        <i class="uil uil-comment-dots"></i>
        <span class="count"><?= mysqli_num_rows($comments) ?></span>
      </div>
    </div>

    <!-- Comment form -->
    <div class="comment_section">
      <h3>Comments</h3>
      <?php if (isset($_SESSION['user-id'])): ?>
        <form class="comment_form" method="POST">
          <textarea name="comment" required placeholder="Write your comment here..."></textarea>
          <button type="submit" class="btn">Post Comment</button>
        </form>
      <?php else: ?>
        <p style="color:white;">Please <a href="signin.php">Sign in</a> to comment.</p>
      <?php endif; ?>

      <div class="comments_list">
        <?php while ($row = mysqli_fetch_assoc($comments)): ?>
          <div class="comment">
            <div class="comment_avatar">
              <img src="image/<?= $row['avatar'] ?>" />
            </div>
            <div class="comment_details">
              <h5><?= $row['firstname'] . ' ' . $row['lastname'] ?></h5>
              <small><?= date("M d, Y - H:i", strtotime($row['date_time'])) ?></small>
              <p><?= $row['comment'] ?></p>
            </div>
          </div>
        <?php endwhile; ?>
      </div>
    </div>
  </div>
</section>

<!-- Footer (same as your original) -->
<?php include "partials/footer_post.php";