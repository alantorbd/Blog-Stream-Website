<?php include 'partials/header.php';

$current_user_id = $_SESSION['user-id'];
if (isset($_SESSION['user_is_admin'])) {
  $query = "SELECT id, title, category_id,author_id FROM posts ORDER BY id DESC";
} else {
  $query = "SELECT id, title, category_id,author_id FROM posts  WHERE author_id=$current_user_id ORDER BY id DESC";
}
$posts = mysqli_query($connection, $query);


$earnings_query = "SELECT * FROM earnings ";
$earnings_result = mysqli_query($connection, $earnings_query);
// $earnings = mysqli_fetch_array($earnings_result);
while ($earning = mysqli_fetch_assoc($earnings_result)) {
  $like_query = "SELECT COUNT(*) AS total_likes FROM likes WHERE post_id=" . $earning['post_id'];
  $like_result = mysqli_query($connection, $like_query);
  $like_data = mysqli_fetch_assoc($like_result);
  $total_like = $like_data['total_likes'];

  $amount = 0;

  if ($total_like > 10) {

    $amount = 26.25 + (($total_like - 10) * 3);
  } else if ($total_like > 5) {

    $amount = 7.5 + (($total_like - 5) * 2.75);
  } else {
    $amount = $total_like * 1.5;
  }





  $update_qurey = "UPDATE earnings SET amount=$amount WHERE post_id=" . $earning['post_id'];
  mysqli_query($connection, $update_qurey);


}




?>

<section class="dashboard">
  <?php if (isset($_SESSION['add-post-success'])): ?>
    <div class="alert_message success container">
      <p>
        <?= $_SESSION['add-post-success'];
        unset($_SESSION['add-post-success']);
        ?>
      </p>
    </div>

  <?php elseif (isset($_SESSION['add-post'])): ?>
    <div class="alert_message error container">
      <p>
        <?= $_SESSION['add-post'];
        unset($_SESSION['add-post']);
        ?>
      </p>
    </div>

  <?php elseif (isset($_SESSION['delete-post-success'])): ?>
    <div class="alert_message success container">
      <p>
        <?= $_SESSION['delete-post-success'];
        unset($_SESSION['delete-post-success']);
        ?>
      </p>
    </div>
  <?php elseif (isset($_SESSION['edit-post-success'])): ?>
    <div class="alert_message success container">
      <p>
        <?= $_SESSION['edit-post-success'];
        unset($_SESSION['edit-post-success']);
        ?>
      </p>
    </div>
  <?php endif ?>
  <div class="container dashboard_container">
    <button id="show_sidebar-btn" class="sidebar_toggle">
      <i class="uil uil-angle-right-b"></i>
    </button>
    <button id="hide_sidebar-btn" class="sidebar_toggle">
      <i class="uil uil-angle-right-b"></i>
    </button>
    <aside>
      <ul>
        <li>
          <a href="add-post.php"><i class="uil uil-pen"></i>
            <h5>Add Post</h5>
          </a>
        </li>
        <li>
          <a href="index.php" class="active"><i class="uil uil-postcard"></i>
            <h5>Manage Posts</h5>
          </a>
        </li>
        <?php if (isset($_SESSION['user_is_admin'])): ?>
          <li>
            <a href="add-user.php"><i class="uil uil-user-plus"></i>
              <h5>Add User</h5>
            </a>
          </li>
          <li>
            <a href="manage-users.php"><i class="uil uil-users-alt"></i>
              <h5>Manage User</h5>
            </a>
          </li>
          <li>
            <a href="add-category.php"><i class="uil uil-edit"></i>
              <h5>Add Category</h5>
            </a>
          </li>
          <li>
            <a href="manage-categories.php"><i class="uil uil-list-ul"></i>
              <h5>Manage Categories</h5>
            </a>
          </li>
        <?php endif ?>
      </ul>
    </aside>
    <main>
      <h2>Manage Posts</h2>
      <?php if (mysqli_num_rows($posts) > 0): ?>
        <table>
          <thead>
            <tr>
              <th>Title</th>
              <th>Author</th>
              <th>Like</th>
              <th>Earnnigs</th>
              <th>Category</th>
              <th>Edit</th>
              <th>Delete</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($post = mysqli_fetch_assoc($posts)): ?>
              <?php
              $category_id = $post['category_id'];
              $category_query = "SELECT title FROM categories WHERE id=$category_id";
              $category_result = mysqli_query($connection, $category_query);
              $category = mysqli_fetch_assoc($category_result);


              ?>
              <tr>
                <td>
                  <?= substr($post['title'], 0, 20) ?> ...

                </td>

                <td>
                  <?php
                  $author_id = $post['author_id'];
                  $author_query = "SELECT username FROM users WHERE id=$author_id";
                  $author_result = mysqli_query($connection, $author_query);
                  $author = mysqli_fetch_assoc($author_result);
                  echo $author['username'];


                  ?>
                </td>
                <td>
                  <?php

                  $like_query = "SELECT COUNT(*) AS total_likes FROM likes WHERE post_id=" . $post['id'];
                  $like_result = mysqli_query($connection, $like_query);
                  $like_data = mysqli_fetch_assoc($like_result);
                  echo $like_data['total_likes'];

                  ?>
                </td>
                <td>
                  <?php
                  $earnings_query = "SELECT SUM(amount) AS total_earnings FROM earnings WHERE post_id=" . $post['id'];
                  $earnings_result = mysqli_query($connection, $earnings_query);
                  $earnings_data = mysqli_fetch_assoc($earnings_result);
                  echo number_format($earnings_data['total_earnings'], 2);
                  ?>
                </td>
                <td><?= $category['title'] ?></td>
                <td><a href="<?= ROOT_URL ?>admin/edit-post.php?id=<?= $post['id'] ?>" class="btn sm">Edit</a></td>
                <td>
                  <a href="<?= ROOT_URL ?>admin/delete-post.php?id=<?= $post['id'] ?>" class="btn sm danger">Delete</a>
                </td>
              </tr>
            <?php endwhile ?>
          </tbody>
        </table>
      <?php else: ?>
        <div class="alert_message error"><?= "No posts found" ?></div>
      <?php endif ?>
    </main>
  </div>
</section>

<?php include '../partials/footer.php'; ?>