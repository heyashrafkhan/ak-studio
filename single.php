<?php
/**
 * The template for displaying all single posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package AK_Studio
 */

get_header();
?>

	<main id="primary" class="site-main">
		<?php while ( have_posts() ) : the_post(); ?>

			<?php
			$blog_page_url = '';
			if ( get_option( 'page_for_posts' ) ) {
				$blog_page_url = get_permalink( get_option( 'page_for_posts' ) );
			}
			if ( ! $blog_page_url ) {
				$blog_page_url = esc_url( home_url( '/' ) );
			}
			?>

			<article class="section section-header" aria-labelledby="post-title">
				<div class="container">
					<div class="post-header-inner reveal">
						<a href="<?php echo esc_url( $blog_page_url ); ?>" class="back-link">
							<span aria-hidden="true">←</span> <?php esc_html_e( 'Back to Blog', 'ak-studio' ); ?>
						</a>
						<p class="post-meta">
							<?php if ( has_category() ) : ?>
								<span class="post-category"><?php echo wp_kses_post( get_the_category_list( ', ' ) ); ?></span>
							<?php endif; ?>
							<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
						</p>
						<h1 id="post-title"><?php the_title(); ?></h1>
					</div>
				</div>
			</article>

			<section class="section section-muted" aria-label="Post content">
				<div class="container">
					<div class="post-content-inner">
						<div class="post-body reveal">
							<?php if ( has_post_thumbnail() ) : ?>
								<figure class="post-image reveal">
									<?php the_post_thumbnail( 'large', array( 'loading' => 'lazy', 'alt' => get_the_title() ) ); ?>
									<?php if ( get_the_post_thumbnail_caption() ) : ?>
										<figcaption><?php echo wp_kses_post( get_the_post_thumbnail_caption() ); ?></figcaption>
									<?php endif; ?>
								</figure>
							<?php endif; ?>

							<?php the_content(); ?>
						</div>

						<nav class="post-navigation" aria-label="Post navigation">
							<div class="post-nav-prev">
								<?php previous_post_link( '<span aria-hidden="true">←</span> %link' ); ?>
							</div>
							<div class="post-nav-next">
								<?php next_post_link( '%link <span aria-hidden="true">→</span>' ); ?>
							</div>
						</nav>

						<?php
						if ( comments_open() || get_comments_number() ) :
							comments_template();
						endif;
						?>
					</div>
				</div>
			</section>

		<?php endwhile; // End of the loop. ?>

	</main><!-- #main -->

<?php
get_footer();