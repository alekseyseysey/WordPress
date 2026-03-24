<?php
if (!defined('ABSPATH')) {
    exit;
}

$theme_uri = get_template_directory_uri();

$logo_desktop = fotoprokat24_get_option('logo_desktop');
$logo_mobile  = fotoprokat24_get_option('logo_mobile');

$favorite_link  = fotoprokat24_get_option('favorite_link', '#');
$favorite_count = fotoprokat24_get_option('favorite_count', 0);

$compare_link  = fotoprokat24_get_option('compare_link', '#');
$compare_count = fotoprokat24_get_option('compare_count', 0);

$cart_link  = fotoprokat24_get_option('cart_link', '#');
$cart_count = fotoprokat24_get_option('cart_count', 0);

$profile_link = fotoprokat24_get_option('profile_link', '#');
$show_profile = (bool) fotoprokat24_get_option('show_profile', true);

$locked_link = fotoprokat24_get_option('locked_link', '#');
$show_locked = (bool) fotoprokat24_get_option('show_locked', true);
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

    <header class="site-header">
        <div class="container site-header__inner">
            <div class="header-actions header-actions--left">
                <a href="<?php echo esc_url($favorite_link); ?>" class="header-action">
                    <img src="<?php echo esc_url($theme_uri . '/assets/img/star.svg'); ?>" alt="Избранное">
                    <span class="header-action__badge header-action__badge--green"></span>
                </a>

                <a href="<?php echo esc_url($compare_link); ?>" class="header-action">
                    <img src="<?php echo esc_url($theme_uri . '/assets/img/compare.svg'); ?>" alt="Сравнение">
                    <span class="header-action__badge header-action__badge--green"></span>
                </a>

                <a href="<?php echo esc_url($cart_link); ?>" class="header-action">
                    <img src="<?php echo esc_url($theme_uri . '/assets/img/shopping-cart.svg'); ?>" alt="Корзина">
                    <span class="header-action__badge header-action__badge--green"></span>
                </a>
            </div>

            <a class="logo" href="<?php echo esc_url(home_url('/')); ?>">
                <picture>
                    <?php if (!empty($logo_mobile['url'])): ?>
                        <source srcset="<?php echo esc_url($logo_mobile['url']); ?>" media="(max-width: 790px)">
                    <?php endif; ?>

                    <?php if (!empty($logo_desktop['url'])): ?>
                        <img
                            class="site-header__logo"
                            src="<?php echo esc_url($logo_desktop['url']); ?>"
                            alt="<?php echo esc_attr(get_bloginfo('name')); ?>">
                    <?php else: ?>
                        <img
                            class="site-header__logo"
                            src="<?php echo esc_url($theme_uri . '/assets/img/logo.svg'); ?>"
                            alt="<?php echo esc_attr(get_bloginfo('name')); ?>">
                    <?php endif; ?>
                </picture>
            </a>

            <nav class="main-nav" aria-label="Основное меню">
                <?php
                wp_nav_menu([
                    'theme_location' => 'primary',
                    'container'      => false,
                    'menu_class'     => 'main-nav__list',
                    'fallback_cb'    => false,
                ]);
                ?>
            </nav>

            <div class="header-actions header-actions--right">
                <div class="header-actions header-actions--left display-none">
                    <a href="<?php echo esc_url($favorite_link); ?>" class="header-action">
                        <img src="<?php echo esc_url($theme_uri . '/assets/img/star.svg'); ?>" alt="Избранное">
                        <span class="header-action__badge">
                            <?php echo esc_html((string) $favorite_count); ?>
                        </span>
                    </a>

                    <a href="<?php echo esc_url($compare_link); ?>" class="header-action">
                        <img src="<?php echo esc_url($theme_uri . '/assets/img/compare.svg'); ?>" alt="Сравнение">
                        <span class="header-action__badge">
                            <?php echo esc_html((string) $compare_count); ?>
                        </span>
                    </a>

                    <a href="<?php echo esc_url($cart_link); ?>" class="header-action">
                        <img src="<?php echo esc_url($theme_uri . '/assets/img/shopping-cart.svg'); ?>" alt="Корзина">
                        <span class="header-action__badge header-action__badge--green">
                            <?php echo esc_html((string) $cart_count); ?>
                        </span>
                    </a>
                </div>

                <button class="header-action search" type="button">
                    <img src="<?php echo esc_url($theme_uri . '/assets/img/search.svg'); ?>" alt="Поиск">
                </button>

                <?php if ($show_profile): ?>
                    <a href="<?php echo esc_url($profile_link); ?>" class="header-action user">
                        <img src="<?php echo esc_url($theme_uri . '/assets/img/user.svg'); ?>" alt="Профиль">
                    </a>
                <?php endif; ?>

                <?php if ($show_locked): ?>
                    <a href="<?php echo esc_url($locked_link); ?>" class="header-action locked">
                        <img src="<?php echo esc_url($theme_uri . '/assets/img/locked.svg'); ?>" alt="Locked">
                    </a>
                <?php endif; ?>

                <button class="header-action burger" type="button" aria-label="Открыть меню">
                    <span></span>
                </button>
            </div>
        </div>

        <div class="mobile-menu">
            <nav class="mobile-menu__nav" aria-label="Мобильное меню">
                <?php
                wp_nav_menu([
                    'theme_location' => 'mobile',
                    'container'      => false,
                    'menu_class'     => 'mobile-menu__list',
                    'fallback_cb'    => false,
                ]);
                ?>
            </nav>
        </div>
    </header>