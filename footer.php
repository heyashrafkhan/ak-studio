<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package AK_Studio
 */

?>

	<footer id="colophon" class="site-footer">
		<div class="container footer-layout">
        <a class="brand" href="/" aria-label="Ashraf Khan home">
          <span>Ashraf</span>
          <i aria-hidden="true"></i>
          <span>Khan</span>
        </a>
        <p class="copyright">© <?php echo date( 'Y' ); ?> Ashraf Khan. Speed, security, and scalability for WordPress.</p>
      </div>
	</footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
