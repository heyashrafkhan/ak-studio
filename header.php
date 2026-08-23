<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package AK_Studio
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>

    <head>
        <meta charset="<?php bloginfo( 'charset' ); ?>">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="color-scheme" content="dark">
        <meta name="theme-color" content="#030303">
        <title>Ashraf Khan | WordPress Engineer</title>
        <link rel="profile" href="https://gmpg.org/xfn/11">
        <?php wp_head(); ?>
    </head>

    <body <?php body_class(); ?> data-home-url="<?php echo esc_url( home_url( '/' ) ); ?>">
        <?php wp_body_open(); ?>
        <div id="page" class="site">
            <a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'ak-studio' ); ?></a>
            <aside class="side-rail" aria-label="Social links">
                <a class="rail-mark" href="/" aria-label="Ashraf Khan home">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64">
                        <g stroke="#E6E6E6" stroke-width="7" stroke-linecap="round" fill="none">
                            <line x1="16" y1="24" x2="24" y2="16" />
                            <line x1="20" y1="40" x2="40" y2="20" />
                            <line x1="36" y1="44" x2="48" y2="32" />
                        </g>
                    </svg>
                </a>
                <div class="rail-count" aria-hidden="true"><span>01</span><em>/</em><span>05</span><i></i></div>
                <ul class="rail-links">
                    <li>
                        <a href="https://linkedin.com/" rel="noopener noreferrer" aria-label="LinkedIn">
                            <svg viewBox="0 0 24 24" width="16" height="16" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z" />
                                <rect x="2" y="9" width="4" height="12" />
                                <circle cx="4" cy="4" r="2" />
                            </svg>
                        </a>
                    </li>
                    <li>
                        <a href="https://github.com/" rel="noopener noreferrer" aria-label="GitHub">
                            <svg viewBox="0 0 24 24" width="16" height="16" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9 19c-5 1.5-5-2.5-7-3m14 6v-3.87a3.37 3.37 0 0 0-.94-2.61c3.14-.35 6.44-1.54 6.44-7A5.44 5.44 0 0 0 20 4.77 5.07 5.07 0 0 0 19.91 1S18.73.65 16 2.48a13.38 13.38 0 0 0-7 0C6.27.65 5.09 1 5.09 1A5.07 5.07 0 0 0 5 4.77a5.44 5.44 0 0 0-1.5 3.78c0 5.42 3.3 6.61 6.44 7A3.37 3.37 0 0 0 9 18.13V22" />
                            </svg>
                        </a>
                    </li>
                    <li>
                        <a href="https://instagram.com/" rel="noopener noreferrer" aria-label="Instagram">
                            <svg viewBox="0 0 24 24" width="16" height="16" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="2" y="2" width="20" height="20" rx="5" ry="5" />
                                <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" />
                                <line x1="17.5" y1="6.5" x2="17.51" y2="6.5" />
                            </svg>
                        </a>
                    </li>
                    <li>
                        <a href="mailto:hello@ashrafkhan.me" aria-label="Email">
                            <svg viewBox="0 0 24 24" width="16" height="16" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
                                <polyline points="22,6 12,13 2,6" />
                            </svg>
                        </a>
                    </li>
                </ul>
            </aside>
            <div class="page-shell">
                <header id="masthead" class="site-header" data-header>
                    <div class="container">
                        <nav class="navbar" aria-label="Primary navigation">
                            <a class="brand" href="/" aria-label="Ashraf Khan home">
                                <span>Ashraf</span>
                                <i aria-hidden="true"></i>
                                <span>Khan</span>
                            </a>
                            <button class="nav-toggle" type="button" aria-label="Open menu" aria-expanded="false" aria-controls="primary-menu" data-nav-toggle>
                                <span></span>
                                <span></span>
                            </button>
                            <?php
                            // Dynamic primary menu. Falls back to wp_page_menu() if no menu assigned.
                            wp_nav_menu(
                                array(
                                    'theme_location' => 'menu-1',
                                    'container'      => false,
                                    'menu_id'        => 'primary-menu',
                                    'menu_class'     => 'nav-menu',
                                    'fallback_cb'    => 'wp_page_menu',
                                    'items_wrap'     => '<ul id="%1$s" class="%2$s" data-nav-menu>%3$s</ul>',
                                )
                            );
                            ?>
                        </nav>
                    </div>
                </header>