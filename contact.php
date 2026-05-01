<?php include 'partials/header_contact.php' ?>
<section id="contact" class="contact-section">
  <div class="container">
    <!-- Heading -->
    <div class="heading">
      <h2>Contact <span class="highlight">Us</span></h2>
      <p>We’d love to hear from you! Get in touch with us for inquiries, feedback, or just to say hello.</p>
    </div>

    <!-- Contact Content -->
    <div class="contact-content">
      <!-- Contact Info -->
      <div class="contact-info">
        <div class="info-card">
          <i class="fas fa-phone"></i>
          <h4>Phone : </h4>
          <p>&nbsp; +88015-1842-7143</p>
        </div>
        <div class="info-card">
          <i class="fas fa-envelope"></i>
          <h4>Email : </h4>
          <p>&nbsp;contact@blogstream.com</p>
        </div>
        <div class="info-card">
          <i class="fas fa-map-marker-alt"></i>
          <h4>Location : </h4>
          <p>&nbsp; 123 BlogStreet, Stream City, BD</p>
        </div>
      </div>

      <!-- Contact Form -->
      <div class="contact-form">
        <form action="#" method="post">
          <div class="form-group">
            <input type="text" name="name" placeholder="Your Name" required />
          </div>
          <div class="form-group">
            <input type="email" name="email" placeholder="Your Email" required />
          </div>
          <div class="form-group">
            <textarea name="message" rows="6" placeholder="Your Message" required></textarea>
          </div>
          <button type="submit" class="cta-button">Send Message</button>
        </form>
      </div>
    </div>
  </div>
</section>

<?php include 'partials/footer.php' ?>