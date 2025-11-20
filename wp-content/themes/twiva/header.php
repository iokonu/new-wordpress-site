<?php
/**
 * Header file for the Twiva WordPress  theme.
**/

?><!DOCTYPE html>
<html class="no-js" <?php language_attributes(); ?>>
	<head>
        <meta charset="<?php bloginfo( 'charset' ); ?>">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title>Twiva - Africa's Platform for Creators</title>
        <meta name="description" content="Twiva is a creator-first, tech-enabled platform that serves as an end-to-end ecosystem. Our purpose is to equip creators with the skills, tools, resources, and access they need to succeed as online entrepreneurs." />
        <meta name="keywords" content="Twiva, creator platform, influencer marketing, digital creators, online entrepreneurs, content creators, creator economy, social commerce, creator tools, creator resources, creator training, tech-enabled platform, creator ecosystem, influencer platform, creator skills development">
        <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=5"/>
        <meta name="HandheldFriendly" content="True">
        <meta name="MobileOptimized" content="320">
        <link rel="icon" type="image/png" href="<?php echo get_template_directory_uri(); ?>/images/favicon/favicon-96x96.png" sizes="96x96" />
        <link rel="icon" type="image/svg+xml" href="<?php echo get_template_directory_uri(); ?>/images/favicon/favicon.svg" />
        <link rel="shortcut icon" href="<?php echo get_template_directory_uri(); ?>/images/favicon/favicon.ico" />
        <link rel="apple-touch-icon" sizes="180x180" href="<?php echo get_template_directory_uri(); ?>/images/favicon/apple-touch-icon.png" />
        <meta name="apple-mobile-web-app-title" content="Twiva" />
        <link rel="manifest" href="<?php echo get_template_directory_uri(); ?>/images/favicon/site.webmanifest" />
        <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/main.css">
        <?php wp_head(); ?>
	</head>
    <body <?php body_class(); ?>>
    <script>
        document.addEventListener('click', function(e){
            var el = e.target.closest('a[data-has-children]');
            if (!el) return;
            e.preventDefault(); // stop page jumping
            var expanded = el.getAttribute('aria-expanded') === 'true';
            el.setAttribute('aria-expanded', expanded ? 'false' : 'true');

            // Toggle a class on the li for your CSS to show/hide submenus:
            var li = el.closest('li');
            if (li) li.classList.toggle('submenu-open', !expanded);
        });
    </script>

    <div class="site_frame">
        <div class="site_navigation">
            <?php
            wp_nav_menu( array(
                'theme_location' => 'primary',
                'menu_class'     => 'mobile_menu',
                'container'      => 'nav',
                'container_class'=> 'mobile_menu_nav',
                'walker'         => new Custom_Walker_Nav_Menu()
            ) );
            ?>
        </div>
        <div class="site_content">
            <header class="header sts-fixed">
                <div class="wrap">
                    <div class="header_left">
                        <a href="<?php echo home_url(); ?>" class="site_logo" title="Twiva - Africa's Platform for Creators" aria-label="Twiva - Africa's Platform for Creators">
                            <img src="<?php echo get_template_directory_uri(); ?>/images/twiva.svg" alt="Twiva - Africa's Platform for Creators">
                        </a>
                    </div>
                    <div class="header_middle">
                        <?php
                        wp_nav_menu( array(
                            'theme_location' => 'primary',
                            'menu_class'     => 'main-menu',
                            'container'      => 'nav',
                            'container_class'=> 'main-nav',
                        ) );
                        ?>
                    </div>
                    <div class="header_right">
                        <a href="https://twiva.com/login" class="mobile_login_btn">
                            <svg class="mobile_login_btn_svg"><use xlink:href="#user" xmlns:xlink="http://www.w3.org/1999/xlink"></use></svg>
                        </a>
                        <div class="menu_toggle" aria-label="Open Menu">
                            <div class="menu_toggle_icon">
                                <span></span>
                                <span></span>
                                <span></span>
                                <span></span>
                            </div>
                        </div>
                        <a href="https://twiva.com/login" class="login_btn" aria-label="Log In"><span>Log In</span></a>
                    </div>
                </div>
            </header>
            <div class="main_app_content">


