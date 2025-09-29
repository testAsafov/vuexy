<?php
/**
 * Enqueue only the assets needed for the sign-in page.
 *
 * This keeps functions.php clean and lets us migrate templates to get_header/get_footer later.
 */

if (!function_exists('bc_enqueue_signin_assets')) {
    function bc_enqueue_signin_assets() {
        $theme_uri = get_template_directory_uri();
        $assets    = $theme_uri . '/assets';
        $ver       = wp_get_theme()->get('Version');
        
        wp_enqueue_style('telegram-plugin', "$assets/css/telegram-plugin.css", ['vuexy-page-auth'], $ver);

        if (!is_page('signin')) {
            return;
        }

        // Styles (minimal set for page-signin)
        wp_enqueue_style('vuexy-core', "$assets/vendor/css/rtl/core.css", [], $ver);
        wp_enqueue_style('vuexy-theme', "$assets/vendor/css/rtl/theme-default.css", ['vuexy-core'], $ver);
        wp_enqueue_style('vuexy-demo', "$assets/css/demo.css", ['vuexy-theme'], $ver);
        wp_enqueue_style('vuexy-page-auth', "$assets/vendor/css/pages/page-auth.css", ['vuexy-demo'], $ver);
        // wp_enqueue_style('telegram-plugin', "$assets/css/telegram-plugin.css", ['vuexy-page-auth'], $ver);
        // Icons: tabler only (fontawesome/flags не нужны на signin, если иконки FA/flags не используются)
        wp_enqueue_style('tabler-icons', "$assets/vendor/fonts/tabler-icons.css", [], $ver);

        // Vendor: FormValidation CSS is sometimes required (kept here for safety)
        wp_enqueue_style('formvalidation', "$assets/vendor/libs/@form-validation/form-validation.css", [], $ver);

        // Expose assetsPath to window before helpers/config run (same effect as data-assets-path)
        $inline_before = 'window.assetsPath = ' . wp_json_encode($assets . '/') . ';';

        // Scripts
        wp_enqueue_script('vuexy-helpers', "$assets/vendor/js/helpers.js", [], $ver, true);
        wp_add_inline_script('vuexy-helpers', $inline_before, 'before');

        // Config after helpers
        wp_enqueue_script('vuexy-config', "$assets/js/config.js", ['vuexy-helpers'], $ver, true);

        // FormValidation vendors
        wp_enqueue_script('fv-popular', "$assets/vendor/libs/@form-validation/popular.js", [], $ver, true);
        wp_enqueue_script('fv-bs5', "$assets/vendor/libs/@form-validation/bootstrap5.js", ['fv-popular'], $ver, true);
        wp_enqueue_script('fv-autofocus', "$assets/vendor/libs/@form-validation/auto-focus.js", ['fv-popular'], $ver, true);

        // Main + page script (main.js безопасен: проверяет наличие элементов)
        wp_enqueue_script('vuexy-main', "$assets/js/main.js", ['vuexy-config'], $ver, true);
        wp_enqueue_script('vuexy-pages-auth', "$assets/js/pages-auth.js", ['vuexy-main', 'fv-popular', 'fv-bs5', 'fv-autofocus'], $ver, true);
    }
}

add_action('wp_enqueue_scripts', 'bc_enqueue_signin_assets');
