<?php include 'partials/header_about.php'; ?>

<section id="about" class="about-section">
  <div class="container">
    <div class="heading">
      <h2>About Us</h2>
      <p>
        Unleashing the power of creativity, knowledge, and connection. BlogStream is your trusted platform for bold
        ideas and meaningful conversations.
      </p>
    </div>

    <div class="about-content-wrapper">
      <!-- Left Content -->
      <div class="about-left">
        <h3>Our Story</h3>
        <p>
          BlogStream was born from a passion for storytelling and innovation. We aim to bridge the gap between
          information and inspiration, bringing people together in a vibrant community.
        </p>
        <h3>What We Do</h3>
        <p>
          From thought-provoking blogs to helpful guides and resources, we empower our readers with content that sparks
          curiosity and fuels growth.
        </p>
        <a href="<?= ROOT_URL ?>contact.php" class="cta-button">Join Our Community</a>
      </div>

      <!-- Right Content -->
      <div class="about-right">
        <div class="about-image">
          <img src="image/about.jpeg" alt="BlogStream Community" height="150px">
        </div>
        <div class="stat-card">
          <?php
          $query = "select count(id) as val from users";
          $query_result = mysqli_query($connection, $query);
          $num = mysqli_fetch_assoc($query_result);

          ?>
          <h3><?= $num['val'] ?></h3>
          <p>Our Members</p>
        </div>
        <div class="stat-card">
          <?php
          $query = "select count(id) as val from posts";
          $query_result = mysqli_query($connection, $query);
          $num = mysqli_fetch_assoc($query_result);

          ?>
          <h3><?= $num['val'] ?></h3>
          <p>Articles Published</p>
        </div>
      </div>
    </div>

    <div class="values-section">
      <h3>Our Values</h3>
      <div class="values-grid">
        <div class="value-card">
          <i class="fas fa-lightbulb"></i>
          <h4>Innovation</h4>
          <p>We bring fresh ideas to life with creativity and vision.</p>
        </div>
        <div class="value-card">
          <i class="fas fa-users"></i>
          <h4>Community</h4>
          <p>Your voice matters. Together, we thrive as a community.</p>
        </div>
        <div class="value-card">
          <i class="fas fa-star"></i>
          <h4>Excellence</h4>
          <p>Every piece of content is crafted with precision and care.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include 'partials/footer.php' ?>