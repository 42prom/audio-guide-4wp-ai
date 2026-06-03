<?php
/**
 * Blank-canvas page template for the [agwpai_fullscreen] shortcode.
 *
 * Loaded by Shortcode_Handler::maybe_use_fullscreen_template() via the
 * template_include filter. Skips the theme's header/footer so only the
 * chat (rendered via wp_footer) is visible.
 *
 * @package    AudioGuide4WP
 * @subpackage AudioGuide4WP/public/views
 */

if (!defined('WPINC')) {
    die;
}

$GLOBALS['agwpai_fullscreen_active'] = true;
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="robots" content="noindex, nofollow">
    <title><?php
        if (is_singular()) {
            echo esc_html(get_the_title());
        } else {
            bloginfo('name');
        }
    ?></title>
    <?php wp_head(); ?>
</head>
<body <?php body_class('agwpai-fullscreen-active'); ?>>
    <?php wp_footer(); ?>
</body>
</html>
