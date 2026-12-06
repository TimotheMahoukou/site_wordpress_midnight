<?php

function mmi_theme_setup() {
    add_theme_support('title-tag');

    add_theme_support('post-thumbnails');

    add_theme_support('wp-block-styles');

    add_theme_support('align-wide');
}
add_action('after_setup_theme', 'mmi_theme_setup');

?>