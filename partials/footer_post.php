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
        <!-- footer sections as before -->
    </div>
    <div class="footer_copyright">
        <small>Copyright &copy; 2024 AL ANTOR WEBSITES</small>
    </div>
</footer>

<!-- Like Script -->
<script>
    document.addEventListener("DOMContentLoaded", () => {
        const likeBtn = document.querySelector(".like_button");
        likeBtn?.addEventListener("click", () => {
            const postId = likeBtn.dataset.post;
            const countSpan = likeBtn.querySelector(".count");

            let liked = likeBtn.classList.toggle("liked");

            fetch("like-handler.php", {
                method: "POST",
                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                body: `post_id=${postId}&action=${liked ? 'like' : 'unlike'}`
            })
                .then(res => res.text())
                .then(count => countSpan.textContent = count);
        });
    });
</script>
</body>

</html>