<?php
add_action('wp_enqueue_scripts', 'bc_enqueue_telegram_assets');

function bc_enqueue_telegram_assets() {
    wp_enqueue_script(
        'tg-script',
        get_template_directory_uri() . '/tg-auth.js',
        ['jquery'],
        wp_get_theme()->get('Version'),
        true
    );
}

add_action("init", "bc_login_process");

function bc_login_process() {
	if (!session_id()) {
		session_start();
	}

	// РЕГИСТРАЦИЯ
	if (isset($_POST["register_user"]) && wp_verify_nonce($_POST["register_user"], "register")) {
		$login = sanitize_text_field($_POST["username"]);
		$email = $_POST["email"];
		$password = $_POST["password"];
		$role = "subscriber";

		$_SESSION["login"] = $login;
		$_SESSION["email"] = $email;

		// Закрываем сессию после записи данных
		session_write_close();

		if (username_exists($login)) {
			wp_redirect(home_url("/signup/?login=exists"));
			exit();
		}

		if (email_exists($email)) {
			wp_redirect(home_url("/signup/?email=exists"));
			exit();
		}

		if (!is_email($email)) {
			wp_redirect(home_url("/signup/?email=invalid"));
			exit();
		}

		unset($_SESSION["login"]);
		unset($_SESSION["email"]);

		$user_data = [
			"user_login" => $login,
			"user_email" => $email,
			"user_pass" => $password,
			"role" => $role,
		];

		$user_id = wp_insert_user($user_data);

		if (is_wp_error($user_id)) {
            wp_redirect(home_url("/signup/?user=failed"));
			exit();
		} else {
            wp_set_current_user($user_id);
			wp_set_auth_cookie($user_id, true);
			do_action("wp_login", $login, get_user_by("id", $user_id));

			wp_redirect(home_url("/logs"));
			exit();
		}
	}

	// АВТОРИЗАЦИЯ
	if (isset($_POST["signin_user"]) && wp_verify_nonce($_POST["signin_user"], "signin")) {
		// Закрываем сессию перед обработкой авторизации
		session_write_close();

		$email_or_username = sanitize_text_field($_POST["email-username"]);

		// Определяем, что ввел пользователь - email или логин
		if (is_email($email_or_username)) {
			// Если это email, получаем пользователя по email
			$user = get_user_by("email", $email_or_username);
			$user_login = $user ? $user->user_login : $email_or_username;
		} else {
			// Если это логин
			$user_login = $email_or_username;
		}

		$credentials = [
			"user_login" => $user_login,
			"user_password" => $_POST["password"],
			"remember" => isset($_POST["rememberme"]) ? true : false,
		];

		$user = wp_signon($credentials);

		if (is_wp_error($user)) {
			wp_redirect(home_url("/signin/?login=failed"));
			exit();
		}

		wp_set_current_user($user->ID);
		wp_set_auth_cookie($user->ID, true);
		do_action("wp_login", $user->user_login, $user);

		wp_redirect(home_url("/logs"));
		exit();
	}
}

add_action('login_form_login', 'redirect_default_login_page');

function redirect_default_login_page() {
    wp_redirect(home_url('/signin'));
    exit;
}

add_action('template_redirect', 'bc_redirect_guests');

function bc_redirect_guests() {
    if (!is_user_logged_in()) {
        $protected_pages = ['dashboard', 'logs'];
        
        if (is_page($protected_pages)) {
            wp_redirect(home_url('/signin'));
            exit;
        }
    }
}

add_filter('show_admin_bar', '__return_false');

// --- Enqueues (split by page) ---
// Keep functions.php tidy and include page-specific enqueues from /inc
require_once get_template_directory() . '/inc/enqueue-signin.php';

// --- HTML attributes & body classes ---
require_once get_template_directory() . '/inc/html-attrs.php';