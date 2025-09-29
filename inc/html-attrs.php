<?php
/**
 * Add Vuexy-specific html/body attributes via WordPress filters.
 *
 * This prepares us to migrate templates to get_header()/get_footer() later.
 * While pages still contain raw <html> tags, these filters will be harmless.
 */

if (!function_exists('bc_filter_language_attributes')) {
    function bc_filter_language_attributes($output) {
        // Apply only on sign-in page for now
        if (is_page('signin')) {
            // Keep theme + style hints for Vuexy
            $output .= ' data-theme="theme-default" data-style="light"';
            // data-template is optional on auth pages; add if you rely on it:
            // $output .= ' data-template="vertical-menu-template-no-customizer"';
        }
        return $output;
    }
}
add_filter('language_attributes', 'bc_filter_language_attributes');

if (!function_exists('bc_filter_body_class')) {
    function bc_filter_body_class($classes) {
        if (is_page('signin')) {
            // Mirror Vuexy classes from your current <html> usage, but on <body>
            $classes[] = 'light-style';
            $classes[] = 'layout-wide';
            $classes[] = 'customizer-hide'; // optional, hides template customizer
        }
        return $classes;
    }
}
add_filter('body_class', 'bc_filter_body_class');
