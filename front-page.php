<!doctype html>

<html
    lang="ru"
    class="light-style layout-wide customizer-hide"
    dir="ltr"
    data-theme="theme-default"
    data-assets-path="<?php echo get_theme_file_uri("/assets/"); ?>"
    data-template="vertical-menu-template"
    data-style="light">
    <head>
        <meta charset="utf-8" />
        <meta
            name="viewport"
            content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0"
        />
        <meta name="description" content="" />
        
        <title>Main Page</title>

        <!-- Core CSS -->
	    <link rel="stylesheet" href="<?php echo get_theme_file_uri("/assets/vendor/css/rtl/core.css"); ?>" class="template-customizer-core-css" />
	    <link rel="stylesheet" href="<?php echo get_theme_file_uri("/assets/vendor/css/rtl/theme-default.css"); ?>" class="template-customizer-theme-css" />
        <link rel="stylesheet" href="<?php echo get_theme_file_uri("/assets/css/demo.css"); ?>" />
        
        <!-- Custom CSS -->
        <link rel="stylesheet" href="<?php echo get_theme_file_uri("/assets/css/main.css"); ?>" />
    </head>
    <body>
        <div class="main_page">
            <h1 class="h1 text-center" style="line-height: 1.2;">Добро&nbsp;пожаловать на&nbsp;сайт!</h1>
            <div class="d-flex gap-6">
                <?php
                if (is_user_logged_in()) {
                    ?>
                    <a class="btn btn-primary main_btn" href="<?php echo home_url("/logs"); ?>">Логи</a>
                    <a class="btn btn-primary main_btn" href="<?php echo home_url("/wp-admin"); ?>">Админ панель</a>
                    <a class="btn btn-danger main_btn" href="<?php echo wp_logout_url(home_url('/')) ?>">Выйти</a>
                    <?php
                } else {
                    ?>
                    <a class="btn btn-danger main_btn" href="<?php echo home_url("/signup"); ?>">Регистрация</a>
                    <a class="btn btn-primary main_btn" href="<?php echo home_url("/signin"); ?>">Войти</a>
                    <?php
                }
                ?>
            </div>
        </div>

<?php get_footer();