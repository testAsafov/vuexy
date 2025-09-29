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
        content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

        <title>Register Basic - Pages | Vuexy - Bootstrap Admin Template</title>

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

        <link rel="stylesheet" href="<?php echo get_theme_file_uri("/assets/vendor/css/rtl/core.css"); ?>" class="template-customizer-core-css" />
        <link rel="stylesheet" href="<?php echo get_theme_file_uri("/assets/vendor/css/rtl/theme-default.css"); ?>" class="template-customizer-theme-css" />

        <link rel="stylesheet" href="<?php echo get_theme_file_uri("/assets/css/demo.css"); ?>" />

        <!-- Vendors CSS -->
        <link rel="stylesheet" href="<?php echo get_theme_file_uri("/assets/vendor/libs/node-waves/node-waves.css"); ?>" />

        <link rel="stylesheet" href="<?php echo get_theme_file_uri("/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css"); ?>" />
        <link rel="stylesheet" href="<?php echo get_theme_file_uri("/assets/vendor/libs/typeahead-js/typeahead.css"); ?>" />
        <!-- Vendor -->
        <link rel="stylesheet" href="<?php echo get_theme_file_uri("/assets/vendor/libs/@form-validation/form-validation.css"); ?>" />

        <!-- Page CSS -->
        <!-- Page -->
        <link rel="stylesheet" href="<?php echo get_theme_file_uri("/assets/vendor/css/pages/page-auth.css"); ?>" />
        <link rel="stylesheet" href="<?php echo get_theme_file_uri("/assets/css/telegram-plugin.css"); ?>" />

        <!-- Helpers -->
        <script src="<?php echo get_theme_file_uri("/assets/vendor/js/helpers.js"); ?>"></script>
        <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->

        <!--? Template customizer: To hide customizer set displayCustomizer value false in config.js.  -->
        <script src="<?php echo get_theme_file_uri("/assets/vendor/js/template-customizer.js"); ?>"></script>

        <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
        <script src="<?php echo get_theme_file_uri("/assets/js/config.js"); ?>"></script>
    </head>

    <body>
        <!-- Content -->
        <div class="container-xxl">
        <div class="authentication-wrapper authentication-basic container-p-y">
            <div class="authentication-inner py-6">
            <!-- Register Card -->
            <div class="card">
                <div class="card-body">
                <!-- Logo -->
                <div class="app-brand justify-content-center mb-6">
                    <a href="<?php echo home_url("/"); ?>" class="app-brand-link">
                    <span class="app-brand-logo demo">
                        <svg width="32" height="22" viewBox="0 0 32 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            fill-rule="evenodd"
                            clip-rule="evenodd"
                            d="M0.00172773 0V6.85398C0.00172773 6.85398 -0.133178 9.01207 1.98092 10.8388L13.6912 21.9964L19.7809 21.9181L18.8042 9.88248L16.4951 7.17289L9.23799 0H0.00172773Z"
                            fill="#7367F0" />
                        <path
                            opacity="0.06"
                            fill-rule="evenodd"
                            clip-rule="evenodd"
                            d="M7.69824 16.4364L12.5199 3.23696L16.5541 7.25596L7.69824 16.4364Z"
                            fill="#161616" />
                        <path
                            opacity="0.06"
                            fill-rule="evenodd"
                            clip-rule="evenodd"
                            d="M8.07751 15.9175L13.9419 4.63989L16.5849 7.28475L8.07751 15.9175Z"
                            fill="#161616" />
                        <path
                            fill-rule="evenodd"
                            clip-rule="evenodd"
                            d="M7.77295 16.3566L23.6563 0H32V6.88383C32 6.88383 31.8262 9.17836 30.6591 10.4057L19.7824 22H13.6938L7.77295 16.3566Z"
                            fill="#7367F0" />
                        </svg>
                    </span>
                    <span class="app-brand-text demo text-heading fw-bold">Название сервиса</span>
                    </a>
                </div>
                <!-- /Logo -->
                <h4 class="mb-1">Регистрация</h4>

                <form id="formAuthentication" class="mb-6" action="" method="POST">
                    <div class="mb-6">
                    <label for="username" class="form-label">Логин</label>
                    <input
                        type="text"
                        class="form-control"
                        id="username"
                        name="username"
                        placeholder="Введите ваш логин"
                        value="<?php echo isset($_SESSION["login"]) ? esc_attr($_SESSION["login"]) : ""; ?>"
                        autofocus />
                    </div>

                    <div class="mb-6">
                    <label for="email" class="form-label">Электронная почта</label>
                    <input
                        type="text"
                        class="form-control"
                        id="email"
                        name="email"
                        placeholder="Введите вашу эл. почту"
                        value="<?php echo isset($_SESSION["email"]) ? esc_attr($_SESSION["email"]) : ""; ?>"
                    />
                    </div>

                    <div class="mb-6 form-password-toggle">
                    <label class="form-label" for="password">Пароль</label>
                    <div class="input-group input-group-merge">
                        <input
                        type="password"
                        id="password"
                        class="form-control"
                        name="password"
                        placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                        aria-describedby="password" />
                        <span class="input-group-text cursor-pointer"><i class="ti ti-eye-off"></i></span>
                    </div>
                    </div>

                    <div class="mb-6 form-password-toggle">
                    <label class="form-label" for="confirm-password">Подтвердите пароль</label>
                    <div class="input-group input-group-merge">
                        <input
                        type="password"
                        id="confirm-password"
                        class="form-control"
                        name="confirm-password"
                        placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                        aria-describedby="confirm-password" />
                        <span class="input-group-text cursor-pointer"><i class="ti ti-eye-off"></i></span>
                    </div>
                    </div>

                    <div class="my-8">
                    <div class="form-check mb-0 ms-2">
                        <input class="form-check-input" type="checkbox" id="terms-conditions" name="terms" />
                        <label class="form-check-label" for="terms-conditions">
                        Я соглашаюсь
                        <a href="javascript:void(0);">условиями пользования и политикой конфиденциальности</a>
                        </label>
                    </div>
                    </div>
                    <button class="btn btn-primary d-grid w-100 submit-btn">Создать аккаунт</button>
                    <?php wp_nonce_field("register", "register_user"); ?>
                </form>

                    <?php
                    $login_exists = isset($_GET["login"]) && $_GET["login"] === "exists";
                    $email_exists = isset($_GET["email"]) && $_GET["email"] === "exists";
                    $email_invalid = isset($_GET["email"]) && $_GET["email"] === "invalid";
                    $user_failed = isset($_GET["user"]) && $_GET["user"] === "failed";

                    if ($login_exists || $email_exists) {
                        echo '<p class="text-danger">Логин или email занят. Попробуйте войти вместо регистрации.</p>';
                    }

                    if ($email_invalid) {
                        echo '<p class="text-danger">Некорректный email</p>';
                    }

                    if ($user_failed) {
                        echo '<p class="text-danger">При регистрации прозошла ошибка. Попробуйте снова.</p>';
                    }
                    ?>

                    <p class="text-center">
                        <span>Уже имеете аккаунт?</span>
                        <a href="<?php echo home_url("/signin"); ?>">
                            <span>Войти</span>
                        </a>
                    </p>

                    <div class="divider my-6">
                        <div class="divider-text">или</div>
                    </div>

                    <div class="mb-6 d-flex justify-content-center">
                        <?php
                            if (class_exists('TelegramAuth')) {
                                $telegramAuth = new TelegramAuth();
                                $link = $telegramAuth->generate_auth_link();
                                echo $link;
                            }
                        ?>
                    </div>
                </div>
            </div>
            <!-- Register Card -->
            </div>
        </div>
        </div>
        <!-- / Content -->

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
        <script src="<?php echo get_theme_file_uri("/assets/vendor/libs/@form-validation/popular.js"); ?>"></script>
        <script src="<?php echo get_theme_file_uri("/assets/vendor/libs/@form-validation/bootstrap5.js"); ?>"></script>
        <script src="<?php echo get_theme_file_uri("/assets/vendor/libs/@form-validation/auto-focus.js"); ?>"></script>

        <!-- Main JS -->
        <script src="<?php echo get_theme_file_uri("/assets/js/main.js"); ?>"></script>

        <!-- Page Validation -->
        <script src="<?php echo get_theme_file_uri("/assets/js/pages-auth.js"); ?>"></script>

    	<!-- Custom -->
        <script src="<?php echo get_theme_file_uri("/assets/js/1-telegram-auth.js"); ?>"></script>
    </body>
</html>