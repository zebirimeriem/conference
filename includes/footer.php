</main>

<?php require_once __DIR__ . '/decor.php'; ?>
<style>
    .footer-social {
        display: flex;
        justify-content: center;
        gap: 1rem;
        margin-bottom: 1rem;
    }
    .footer-social .social {
        display: block;
        width: 38px;
        height: 38px;
        color: #F6F3EE;
    }
    .footer-social .social svg {
        display: block;
        width: 38px;
        height: 38px;
    }
    .footer-social .social:hover {
        color: #FF6D24;
    }
</style>
<footer class="site-footer">
    <div class="footer-social">
        <?php echo social_link('mailto:contact@example.com', 'Email', 'mail'); ?>
        <?php echo social_link('https://www.linkedin.com/', 'LinkedIn', 'linkedin'); ?>
        <?php echo social_link('https://www.instagram.com/', 'Instagram', 'instagram'); ?>
        <?php echo social_link('https://www.facebook.com/', 'Facebook', 'facebook'); ?>
        <?php echo social_link('https://x.com/', 'X', 'x'); ?>
    </div>
    <p>&copy; <?php echo date('Y'); ?> Conference Website &middot; Constantine, Algeria</p>
</footer>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="assets/js/main.js"></script>

</body>
</html>