<footer class="custom-footer">
  <div class="container">
    <div class="footer-widgets">
      <?php if (is_active_sidebar('footer-1')) : ?>
        <?php dynamic_sidebar('footer-1'); ?>
      <?php endif; ?>
    </div>

    <div class="footer-bottom">
      <p>&copy; <?php echo date('Y'); ?> Your Site Name. All rights reserved.</p>
    </div>
  </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>