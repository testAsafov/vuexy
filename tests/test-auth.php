<?php

class AuthTestCase extends WP_UnitTestCase {

    /**
     * Тест регистрации пользователя
     */
    public function test_user_registration() {
        // Подготовка данных
        $_POST = [
            'register_user' => wp_create_nonce('register'),
            'username' => 'testuser',
            'email' => 'test@example.com',
            'password' => 'testpassword123'
        ];

        // Сохраняем оригинальные функции для моков
        $redirect_called = false;
        
        // Мокаем wp_redirect для тестирования
        function wp_redirect($location) {
            global $redirect_called, $redirect_location;
            $redirect_called = true;
            $redirect_location = $location;
        }

        // Запускаем функцию
        bc_login_process();

        // Проверяем что пользователь создался
        $user = get_user_by('login', 'testuser');
        $this->assertNotFalse($user, 'Пользователь должен быть создан');
        $this->assertEquals('test@example.com', $user->user_email, 'Email должен совпадать');
        
        // Очистка
        wp_delete_user($user->ID);
    }

    /**
     * Тест регистрации с существующим логином
     */
    public function test_registration_existing_username() {
        // Создаем пользователя
        $existing_user = wp_create_user('existinguser', 'password', 'existing@example.com');
        
        $_POST = [
            'register_user' => wp_create_nonce('register'),
            'username' => 'existinguser',
            'email' => 'new@example.com',
            'password' => 'testpassword123'
        ];

        $redirect_called = false;
        
        bc_login_process();
        
        // Проверяем редирект с ошибкой
        global $redirect_location;
        $this->assertStringContains('login=exists', $redirect_location, 'Должен быть редирект с ошибкой логина');
        
        // Очистка
        wp_delete_user($existing_user);
    }

    /**
     * Тест авторизации по логину
     */
    public function test_login_with_username() {
        // Создаем тестового пользователя
        $user_id = wp_create_user('logintest', 'password123', 'login@example.com');
        
        $_POST = [
            'signin_user' => wp_create_nonce('signin'),
            'email-username' => 'logintest',
            'password' => 'password123'
        ];

        bc_login_process();
        
        // Проверяем что пользователь авторизован
        $current_user = wp_get_current_user();
        $this->assertEquals('logintest', $current_user->user_login, 'Пользователь должен быть авторизован');
        
        // Очистка
        wp_delete_user($user_id);
        wp_logout();
    }

    /**
     * Тест авторизации по email
     */
    public function test_login_with_email() {
        // Создаем тестового пользователя
        $user_id = wp_create_user('emailtest', 'password123', 'emailtest@example.com');
        
        $_POST = [
            'signin_user' => wp_create_nonce('signin'),
            'email-username' => 'emailtest@example.com',
            'password' => 'password123'
        ];

        bc_login_process();
        
        // Проверяем что пользователь авторизован
        $current_user = wp_get_current_user();
        $this->assertEquals('emailtest', $current_user->user_login, 'Пользователь должен быть авторизован по email');
        
        // Очистка
        wp_delete_user($user_id);
        wp_logout();
    }

    /**
     * Тест неправильного пароля
     */
    public function test_login_wrong_password() {
        $user_id = wp_create_user('wrongpass', 'correctpass', 'wrong@example.com');
        
        $_POST = [
            'signin_user' => wp_create_nonce('signin'),
            'email-username' => 'wrongpass',
            'password' => 'wrongpassword'
        ];

        bc_login_process();
        
        global $redirect_location;
        $this->assertStringContains('login=failed', $redirect_location, 'Должен быть редирект с ошибкой авторизации');
        
        wp_delete_user($user_id);
    }

    /**
     * Проверка валидации email
     */
    public function test_invalid_email_registration() {
        $_POST = [
            'register_user' => wp_create_nonce('register'),
            'username' => 'testuser',
            'email' => 'invalid-email',
            'password' => 'password123'
        ];

        bc_login_process();
        
        global $redirect_location;
        $this->assertStringContains('email=invalid', $redirect_location, 'Должен быть редирект с ошибкой email');
    }

    /**
     * Очистка после каждого теста
     */
    public function tearDown(): void {
        parent::tearDown();
        // Очищаем $_POST
        $_POST = [];
        // Очищаем глобальные переменные
        global $redirect_called, $redirect_location;
        $redirect_called = false;
        $redirect_location = '';
    }
}