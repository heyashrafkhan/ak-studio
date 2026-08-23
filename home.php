<?php
/**
 * The home template file
 *
 * This template is used for the blog posts index.
 *
 * @package AK_Studio
 */

// This file is the blog layout page template for the posts index.
get_header();
?>
<main id="primary" class="site-main">
    <section class="section section-header" aria-labelledby="blog-title">
        <div class="container">
            <div class="section-heading reveal">
                <p class="mini-label">Blog</p>
                <h1 id="blog-title">Insights and Guides on WordPress</h1>
                <p class="section-intro">Practical advice for building faster, more secure, and scalable WordPress websites.</p>
            </div>
        </div>
    </section>
    <section class="section section-muted" aria-label="Blog posts">
        <div class="container">
            <div class="blog-list">
                <?php if ( have_posts() ) : ?>
                    <?php while ( have_posts() ) : the_post(); ?>
                        <article id="post-<?php the_ID(); ?>" <?php post_class( 'blog-post reveal' ); ?>>
                            <header class="post-header">
                                <p class="post-meta">
                                    <?php if ( has_category() ) : ?>
                                        <span class="post-category"><?php echo wp_kses_post( get_the_category_list( ', ' ) ); ?></span>
                                    <?php endif; ?>
                                    <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
                                </p>
                                <h2><a href="<?php echo esc_url( get_permalink() ); ?>"><?php the_title(); ?></a></h2>
                            </header>
                            <div class="post-content">
                                <?php the_excerpt(); ?>
                            </div>
                            <footer class="post-footer">
                                <a href="<?php echo esc_url( get_permalink() ); ?>" class="text-link"><?php esc_html_e( 'Read More', 'ak-studio' ); ?> <span aria-hidden="true">→</span></a>
                            </footer>
                        </article>
                    <?php endwhile; ?>

                    <div class="pagination">
                        <?php
                        the_posts_pagination(
                            array(
                                'mid_size'  => 1,
                                'prev_text' => esc_html__( 'Previous', 'ak-studio' ),
                                'next_text' => esc_html__( 'Next', 'ak-studio' ),
                            )
                        );
                        ?>
                    </div>

                <?php else : ?>
                    <article class="blog-post no-results">
                        <header class="post-header">
                            <h2><?php esc_html_e( 'Nothing Found', 'ak-studio' ); ?></h2>
                        </header>
                        <div class="post-content">
                            <p><?php esc_html_e( 'It seems we can’t find what you’re looking for. Perhaps searching can help.', 'ak-studio' ); ?></p>
                        </div>
                    </article>
                <?php endif; ?>
            </div>
        </div>
    </section>
</main><!-- #main -->
<?php
get_footer();