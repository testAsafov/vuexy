<!doctype html>

<html
  lang="ru"
  class="light-style layout-navbar-fixed layout-menu-fixed layout-compact"
  dir="ltr"
  data-theme="theme-default"
  data-assets-path="<?php echo get_theme_file_uri("/assets/"); ?>"
  data-template="vertical-menu-template-no-customizer"
  data-style="light">
  <head>
    <meta charset="utf-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

    <title>Консоль</title>

    <meta name="description" content="" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="<?php echo get_theme_file_uri("/assets/img/favicon/favicon.ico"); ?>" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&ampdisplay=swap"
      rel="stylesheet" />

    <!-- Icons -->
    <link rel="stylesheet" href="<?php echo get_theme_file_uri("/assets/vendor/fonts/fontawesome.css"); ?>" />
    <link rel="stylesheet" href="<?php echo get_theme_file_uri("/assets/vendor/fonts/tabler-icons.css"); ?>" />
    <link rel="stylesheet" href="<?php echo get_theme_file_uri("/assets/vendor/fonts/flag-icons.css"); ?>" />

    <!-- Core CSS -->

    <link rel="stylesheet" href="<?php echo get_theme_file_uri("/assets/vendor/css/rtl/core.css"); ?>" />
    <link rel="stylesheet" href="<?php echo get_theme_file_uri("/assets/vendor/css/rtl/theme-default.css"); ?>" />

    <link rel="stylesheet" href="<?php echo get_theme_file_uri("/assets/css/demo.css"); ?>" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="<?php echo get_theme_file_uri("/assets/vendor/libs/node-waves/node-waves.css"); ?>" />

    <link rel="stylesheet" href="<?php echo get_theme_file_uri("/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css"); ?>" />
    <link rel="stylesheet" href="<?php echo get_theme_file_uri("/assets/vendor/libs/typeahead-js/typeahead.css"); ?>" />
    <link rel="stylesheet" href="<?php echo get_theme_file_uri("/assets/vendor/libs/bootstrap-maxlength/bootstrap-maxlength.css"); ?>" />

    <!-- Page CSS -->

    <link rel="stylesheet" href="<?php echo get_theme_file_uri("/assets/vendor/css/pages/app-chat.css"); ?>" />

    <!-- Helpers -->
    <script src="<?php echo get_theme_file_uri("/assets/vendor/js/helpers.js"); ?>"></script>
    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->

    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
    <script src="<?php echo get_theme_file_uri("/assets/js/config.js"); ?>"></script>
  </head>

  <body>
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            <!-- Menu -->
            <?php get_template_part('template-parts/sidebar') ?>
            <!-- / Menu -->

            <!-- Layout container -->
            <div class="layout-page">
                <!-- Navbar -->
                <?php get_template_part('template-parts/header') ?>
                <!-- / Navbar -->

                <!-- Content wrapper -->
                <div class="content-wrapper">
                    <!-- Content -->
                    <div class="container-xxl flex-grow-1 container-p-y">
                        <h1 class="h1">Консоль</h1>
                    </div>
                    <!-- / Content -->

                    <!-- Footer -->
                    <footer class="content-footer footer bg-footer-theme">
                    <div class="container-xxl">
                        <div
                        class="footer-container d-flex align-items-center justify-content-between py-4 flex-md-row flex-column">
                        <div class="text-body">
                            ©
                            <script>
                            document.write(new Date().getFullYear());
                            </script>
                            , made with ❤️ by <a href="https://pixinvent.com" target="_blank" class="footer-link">Pixinvent</a>
                        </div>
                        <div class="d-none d-lg-inline-block">
                            <a href="https://themeforest.net/licenses/standard" class="footer-link me-4" target="_blank"
                            >License</a
                            >
                            <a href="https://1.envato.market/pixinvent_portfolio" target="_blank" class="footer-link me-4"
                            >More Themes</a
                            >

                            <a
                            href="https://demos.pixinvent.com/vuexy-html-admin-template/documentation/"
                            target="_blank"
                            class="footer-link me-4"
                            >Documentation</a
                            >

                            <a href="https://pixinvent.ticksy.com/" target="_blank" class="footer-link d-none d-sm-inline-block"
                            >Support</a
                            >
                        </div>
                        </div>
                    </div>
                    </footer>
                    <!-- / Footer -->

                    <div class="content-backdrop fade"></div>
                </div>
                <!-- Content wrapper -->
            </div>
            <!-- / Layout page -->
        </div>

        <!-- Overlay -->
        <div class="layout-overlay layout-menu-toggle">
        </div>

        <!-- Drag Target Area To SlideIn Menu On Small Screens -->
        <div class="drag-target">
        </div>
    </div>
    <!-- / Layout wrapper -->

    <!-- Core JS -->
    <!-- build:js assets/vendor/js/core.js -->

    <script src="<?php echo get_theme_file_uri("/assets/vendor/libs/jquery/jquery.js"); ?>"></script>
    <script src="<?php echo get_theme_file_uri("/assets/vendor/libs/popper/popper.js"); ?>"></script>
    <script src="<?php echo get_theme_file_uri("/assets/vendor/js/bootstrap.js"); ?>"></script>
    <script src="<?php echo get_theme_file_uri("/assets/vendor/libs/node-waves/node-waves.js"); ?>"></script>
    <script src="<?php echo get_theme_file_uri("/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"); ?>"></script>
    <script src="<?php echo get_theme_file_uri("/assets/vendor/libs/hammer/hammer.js"); ?>"></script>
    <script src="<?php echo get_theme_file_uri("/assets/vendor/libs/i18n/i18n.js"); ?>"></script>
    <script src="<?php echo get_theme_file_uri("/assets/vendor/libs/typeahead-js/typeahead.js"); ?>"></script>
    <script src="<?php echo get_theme_file_uri("/assets/vendor/js/menu.js"); ?>"></script>

    <!-- endbuild -->

    <!-- Vendors JS -->
    <script src="<?php echo get_theme_file_uri("/assets/vendor/libs/bootstrap-maxlength/bootstrap-maxlength.js"); ?>"></script>

    <!-- Main JS -->
    <script src="<?php echo get_theme_file_uri("/assets/js/main.js"); ?>"></script>

    <!-- Page JS -->
    <script src="<?php echo get_theme_file_uri("/assets/js/app-chat.js"); ?>"></script>

<?php get_footer();