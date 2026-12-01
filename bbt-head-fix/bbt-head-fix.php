
<?php
/**
 * Plugin Name:       BBT Head Fix
 * Description:       Removes the duplicate <title> tag on Elementor Canvas pages. The canvas template prints its own title because the Twenty Twenty-Five theme does not declare title-tag support, and the block theme prints a second one in wp_head. This keeps the canvas one.
 * Version:           0.1.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            Big Binary Trainings
 * License:           GPL-2.0-or-later
 *
 * No settings, no database. Deactivate it and both titles come back.
 */

if (!defined('ABSPATH')) {
    exit;
}

add_action('wp_head', static function (): void {
    if (is_singular() && get_page_template_slug() === 'elementor_canvas') {
        remove_action('wp_head', '_block_template_render_title_tag', 1);
    }
}, 0);
