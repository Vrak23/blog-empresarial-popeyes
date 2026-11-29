<?php
/**
 * Popeyes Louisiana Kitchen - Empresarial Theme Functions
 */

function popeyes_empresarial_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption'));

    register_nav_menus(array(
        'primary' => __('Menu Principal', 'popeyes-empresarial'),
    ));
}
add_action('after_setup_theme', 'popeyes_empresarial_setup');

function popeyes_empresarial_scripts() {
    wp_enqueue_style('popeyes-montserrat-font', 'https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&display=swap', array(), null);
    wp_enqueue_style('popeyes-empresarial-style', get_stylesheet_uri(), array(), '1.2.0');
}
add_action('wp_enqueue_scripts', 'popeyes_empresarial_scripts');

/**
 * Customizer: Footer Settings -> Footer Copyright Text
 */
function popeyes_empresarial_customize_register($wp_customize) {
    $wp_customize->add_section('footer_settings', array(
        'title'    => __('Footer Settings', 'popeyes-empresarial'),
        'priority' => 160,
    ));

    $wp_customize->add_setting('footer_copyright_text', array(
        'default'           => 'Desarrollado por: Rodrigo Daniel Ormeño Llanos',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('footer_copyright_text', array(
        'label'   => __('Footer Copyright Text', 'popeyes-empresarial'),
        'section' => 'footer_settings',
        'type'    => 'textarea',
    ));
}
add_action('customize_register', 'popeyes_empresarial_customize_register');
