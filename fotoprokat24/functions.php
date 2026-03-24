<?php

if (!defined('ABSPATH')) {
    exit;
}


function fotoprokat24_setup(): void
{
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');

    register_nav_menus([
        'primary' => 'Основное меню',
        'mobile'  => 'Мобильное меню',
    ]);
}
add_action('after_setup_theme', 'fotoprokat24_setup');


function fotoprokat24_assets(): void
{
    $theme_path = get_template_directory();
    $theme_uri  = get_template_directory_uri();

    wp_enqueue_style(
        'fotoprokat24-index',
        $theme_uri . '/assets/css/index.css',
        [],
        file_exists($theme_path . '/assets/css/index.css') ? filemtime($theme_path . '/assets/css/index.css') : '1.0'
    );

    wp_enqueue_style(
        'fotoprokat24-header',
        $theme_uri . '/assets/css/header.css',
        ['fotoprokat24-index'],
        file_exists($theme_path . '/assets/css/header.css') ? filemtime($theme_path . '/assets/css/header.css') : '1.0'
    );

    wp_enqueue_style(
        'fotoprokat24-hero',
        $theme_uri . '/assets/css/hero.css',
        ['fotoprokat24-index'],
        file_exists($theme_path . '/assets/css/hero.css') ? filemtime($theme_path . '/assets/css/hero.css') : '1.0'
    );

    wp_enqueue_script(
        'fotoprokat24-main',
        $theme_uri . '/assets/js/index.js',
        [],
        file_exists($theme_path . '/assets/js/index.js') ? filemtime($theme_path . '/assets/js/index.js') : '1.0',
        true
    );
}
add_action('wp_enqueue_scripts', 'fotoprokat24_assets');


function fotoprokat24_acf_options_page(): void
{
    if (!function_exists('acf_add_options_page')) {
        return;
    }

    acf_add_options_page([
        'page_title' => 'Настройки темы',
        'menu_title' => 'Настройки темы',
        'menu_slug'  => 'fotoprokat24-theme-settings',
        'capability' => 'edit_posts',
        'redirect'   => false,
        'position'   => 20,
    ]);
}
add_action('acf/init', 'fotoprokat24_acf_options_page');


function fotoprokat24_register_acf_fields(): void
{
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }


    acf_add_local_field_group([
        'key' => 'group_fotoprokat24_theme_settings',
        'title' => 'Настройки темы',
        'fields' => [
            [
                'key' => 'field_header_tab',
                'label' => 'Header',
                'name' => '',
                'type' => 'tab',
            ],
            [
                'key' => 'field_logo_desktop',
                'label' => 'Логотип desktop',
                'name' => 'logo_desktop',
                'type' => 'image',
                'return_format' => 'array',
                'preview_size' => 'medium',
                'library' => 'all',
            ],
            [
                'key' => 'field_logo_mobile',
                'label' => 'Логотип mobile',
                'name' => 'logo_mobile',
                'type' => 'image',
                'return_format' => 'array',
                'preview_size' => 'medium',
                'library' => 'all',
            ],

            [
                'key' => 'field_favorite_link',
                'label' => 'Ссылка избранного',
                'name' => 'favorite_link',
                'type' => 'url',
            ],
            [
                'key' => 'field_favorite_count',
                'label' => 'Счетчик избранного',
                'name' => 'favorite_count',
                'type' => 'number',
                'default_value' => 0,
            ],

            [
                'key' => 'field_compare_link',
                'label' => 'Ссылка сравнения',
                'name' => 'compare_link',
                'type' => 'url',
            ],
            [
                'key' => 'field_compare_count',
                'label' => 'Счетчик сравнения',
                'name' => 'compare_count',
                'type' => 'number',
                'default_value' => 0,
            ],

            [
                'key' => 'field_cart_link',
                'label' => 'Ссылка корзины',
                'name' => 'cart_link',
                'type' => 'url',
            ],
            [
                'key' => 'field_cart_count',
                'label' => 'Счетчик корзины',
                'name' => 'cart_count',
                'type' => 'number',
                'default_value' => 0,
            ],

            [
                'key' => 'field_profile_link',
                'label' => 'Ссылка профиля',
                'name' => 'profile_link',
                'type' => 'url',
            ],
            [
                'key' => 'field_show_profile',
                'label' => 'Показывать иконку профиля',
                'name' => 'show_profile',
                'type' => 'true_false',
                'ui' => 1,
                'default_value' => 1,
            ],

            [
                'key' => 'field_locked_link',
                'label' => 'Ссылка locked',
                'name' => 'locked_link',
                'type' => 'url',
            ],
            [
                'key' => 'field_show_locked',
                'label' => 'Показывать иконку locked',
                'name' => 'show_locked',
                'type' => 'true_false',
                'ui' => 1,
                'default_value' => 1,
            ],
        ],
        'location' => [
            [
                [
                    'param' => 'options_page',
                    'operator' => '==',
                    'value' => 'fotoprokat24-theme-settings',
                ],
            ],
        ],
    ]);


    acf_add_local_field_group([
        'key' => 'group_fotoprokat24_front_page',
        'title' => 'Главная страница',
        'fields' => [
            [
                'key' => 'field_hero_tab',
                'label' => 'Hero',
                'name' => '',
                'type' => 'tab',
            ],
            [
                'key' => 'field_hero_accent',
                'label' => 'Акцентное слово',
                'name' => 'hero_accent',
                'type' => 'text',
                'default_value' => 'Аренда',
            ],
            [
                'key' => 'field_hero_line_1_rest',
                'label' => 'Первая строка после акцента',
                'name' => 'hero_line_1_rest',
                'type' => 'text',
                'default_value' => 'фото',
            ],
            [
                'key' => 'field_hero_line_2',
                'label' => 'Вторая строка',
                'name' => 'hero_line_2',
                'type' => 'text',
                'default_value' => 'и видео',
            ],
            [
                'key' => 'field_hero_line_3',
                'label' => 'Третья строка',
                'name' => 'hero_line_3',
                'type' => 'text',
                'default_value' => 'оборудования',
            ],
            [
                'key' => 'field_hero_mobile_line_1',
                'label' => 'Mobile строка 1',
                'name' => 'hero_mobile_line_1',
                'type' => 'text',
                'default_value' => 'Аренда фото и видео',
            ],
            [
                'key' => 'field_hero_mobile_line_2',
                'label' => 'Mobile строка 2',
                'name' => 'hero_mobile_line_2',
                'type' => 'text',
                'default_value' => 'оборудования',
            ],
            [
                'key' => 'field_hero_background',
                'label' => 'Фон hero',
                'name' => 'hero_background',
                'type' => 'image',
                'return_format' => 'array',
                'preview_size' => 'large',
                'library' => 'all',
            ],
            [
                'key' => 'field_hero_show_decor',
                'label' => 'Показывать декоративный круг',
                'name' => 'hero_show_decor',
                'type' => 'true_false',
                'ui' => 1,
                'default_value' => 1,
            ],
        ],
        'location' => [
            [
                [
                    'param' => 'page_type',
                    'operator' => '==',
                    'value' => 'front_page',
                ],
            ],
        ],
    ]);
}
add_action('acf/init', 'fotoprokat24_register_acf_fields');

/**
 * Helpers
 */
function fotoprokat24_get_option(string $field_name, $default = '')
{
    if (function_exists('get_field')) {
        $value = get_field($field_name, 'option');
        return $value !== null && $value !== '' ? $value : $default;
    }

    return $default;
}

function fotoprokat24_get_field_value(string $field_name, $post_id = false, $default = '')
{
    if (function_exists('get_field')) {
        $value = get_field($field_name, $post_id);
        return $value !== null && $value !== '' ? $value : $default;
    }

    return $default;
}
