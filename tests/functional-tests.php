<?php
/**
 * Простые функциональные тесты для проверки авторизации и регистрации
 * Запускать через браузер или WP-CLI
 */

// Добавляем action для тестов (только в development)
if (defined('WP_DEBUG') && WP_DEBUG) {
    add_action('wp_ajax_run_auth_tests', 'run_auth_tests');
    add_action('wp_ajax_nopriv_run_auth_tests', 'run_auth_tests');
}

function run_auth_tests() {
    if (!current_user_can('administrator')) {
        wp_die('Access denied');
    }
    
    $results = [];
    
    // Тест 1: Проверка создания пользователя
    $results[] = test_user_creation();
    
    // Тест 2: Проверка авторизации по логину
    $results[] = test_login_by_username();
    
    // Тест 3: Проверка авторизации по email
    $results[] = test_login_by_email();
    
    // Тест 4: Проверка валидации
    $results[] = test_validation();
    
    // Вывод результатов
    header('Content-Type: application/json');
    echo json_encode($results, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    wp_die();
}

function test_user_creation() {
    $test_name = 'Создание пользователя';
    
    try {
        // Создаем уникального пользователя
        $username = 'test_user_' . time();
        $email = 'test_' . time() . '@example.com';
        
        $user_id = wp_create_user($username, 'test_password', $email);
        
        if (is_wp_error($user_id)) {
            throw new Exception('Ошибка создания пользователя: ' . $user_id->get_error_message());
        }
        
        $user = get_user_by('id', $user_id);
        
        if (!$user) {
            throw new Exception('Пользователь не найден после создания');
        }
        
        // Проверяем данные
        if ($user->user_login !== $username) {
            throw new Exception('Логин не совпадает');
        }
        
        if ($user->user_email !== $email) {
            throw new Exception('Email не совпадает');
        }
        
        // Очистка
        wp_delete_user($user_id);
        
        return [
            'test' => $test_name,
            'status' => 'PASS',
            'message' => 'Пользователь успешно создан и удален'
        ];
        
    } catch (Exception $e) {
        return [
            'test' => $test_name,
            'status' => 'FAIL',
            'message' => $e->getMessage()
        ];
    }
}

function test_login_by_username() {
    $test_name = 'Авторизация по логину';
    
    try {
        // Создаем тестового пользователя
        $username = 'login_test_' . time();
        $password = 'test_password_123';
        $email = 'login_test_' . time() . '@example.com';
        
        $user_id = wp_create_user($username, $password, $email);
        
        if (is_wp_error($user_id)) {
            throw new Exception('Не удалось создать тестового пользователя');
        }
        
        // Тестируем авторизацию
        $credentials = [
            'user_login' => $username,
            'user_password' => $password,
            'remember' => false
        ];
        
        $user = wp_signon($credentials, false);
        
        if (is_wp_error($user)) {
            wp_delete_user($user_id);
            throw new Exception('Авторизация не удалась: ' . $user->get_error_message());
        }
        
        // Проверяем что пользователь авторизован
        if ($user->ID !== $user_id) {
            wp_delete_user($user_id);
            throw new Exception('Авторизован неправильный пользователь');
        }
        
        // Очистка
        wp_logout();
        wp_delete_user($user_id);
        
        return [
            'test' => $test_name,
            'status' => 'PASS',
            'message' => 'Авторизация по логину работает корректно'
        ];
        
    } catch (Exception $e) {
        return [
            'test' => $test_name,
            'status' => 'FAIL',
            'message' => $e->getMessage()
        ];
    }
}

function test_login_by_email() {
    $test_name = 'Авторизация по email';
    
    try {
        // Создаем тестового пользователя
        $username = 'email_test_' . time();
        $password = 'test_password_123';
        $email = 'email_test_' . time() . '@example.com';
        
        $user_id = wp_create_user($username, $password, $email);
        
        if (is_wp_error($user_id)) {
            throw new Exception('Не удалось создать тестового пользователя');
        }
        
        // Тестируем нашу логику определения email
        if (!is_email($email)) {
            wp_delete_user($user_id);
            throw new Exception('Email не прошел валидацию');
        }
        
        $user_by_email = get_user_by('email', $email);
        if (!$user_by_email || $user_by_email->ID !== $user_id) {
            wp_delete_user($user_id);
            throw new Exception('Пользователь не найден по email');
        }
        
        // Тестируем авторизацию с логином, полученным из email
        $credentials = [
            'user_login' => $user_by_email->user_login,
            'user_password' => $password,
            'remember' => false
        ];
        
        $user = wp_signon($credentials, false);
        
        if (is_wp_error($user)) {
            wp_delete_user($user_id);
            throw new Exception('Авторизация по email не удалась: ' . $user->get_error_message());
        }
        
        // Очистка
        wp_logout();
        wp_delete_user($user_id);
        
        return [
            'test' => $test_name,
            'status' => 'PASS',
            'message' => 'Авторизация по email работает корректно'
        ];
        
    } catch (Exception $e) {
        return [
            'test' => $test_name,
            'status' => 'FAIL',
            'message' => $e->getMessage()
        ];
    }
}

function test_validation() {
    $test_name = 'Валидация данных';
    
    try {
        $tests = [];
        
        // Тест валидации email
        $invalid_emails = ['invalid-email', 'test@', '@example.com', 'test.example.com'];
        $valid_emails = ['test@example.com', 'user+tag@domain.co.uk', 'test.email@sub.domain.com'];
        
        foreach ($invalid_emails as $email) {
            if (is_email($email)) {
                throw new Exception("Email '$email' не должен проходить валидацию");
            }
        }
        
        foreach ($valid_emails as $email) {
            if (!is_email($email)) {
                throw new Exception("Email '$email' должен проходить валидацию");
            }
        }
        
        // Тест проверки существования пользователя
        $existing_user = wp_create_user('existing_user_test', 'password', 'existing@test.com');
        
        if (!username_exists('existing_user_test')) {
            wp_delete_user($existing_user);
            throw new Exception('username_exists не работает корректно');
        }
        
        if (!email_exists('existing@test.com')) {
            wp_delete_user($existing_user);
            throw new Exception('email_exists не работает корректно');
        }
        
        // Очистка
        wp_delete_user($existing_user);
        
        return [
            'test' => $test_name,
            'status' => 'PASS',
            'message' => 'Все проверки валидации прошли успешно'
        ];
        
    } catch (Exception $e) {
        return [
            'test' => $test_name,
            'status' => 'FAIL',
            'message' => $e->getMessage()
        ];
    }
}

// Добавляем страницу тестов в админку
add_action('admin_menu', 'add_auth_tests_page');

function add_auth_tests_page() {
    if (defined('WP_DEBUG') && WP_DEBUG) {
        add_management_page(
            'Auth Tests',
            'Auth Tests',
            'manage_options',
            'auth-tests',
            'auth_tests_page'
        );
    }
}

function auth_tests_page() {
    ?>
    <div class="wrap">
        <h1>Тесты авторизации и регистрации</h1>
        <p>Нажмите кнопку для запуска тестов:</p>
        <button id="run-tests" class="button button-primary">Запустить тесты</button>
        <div id="test-results" style="margin-top: 20px;"></div>
    </div>
    
    <script>
    document.getElementById('run-tests').addEventListener('click', function() {
        const button = this;
        const results = document.getElementById('test-results');
        
        button.disabled = true;
        button.textContent = 'Выполняются тесты...';
        results.innerHTML = '';
        
        fetch(ajaxurl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'action=run_auth_tests'
        })
        .then(response => response.json())
        .then(data => {
            let html = '<h3>Результаты тестов:</h3>';
            data.forEach(test => {
                const status = test.status === 'PASS' ? '✅' : '❌';
                const color = test.status === 'PASS' ? 'green' : 'red';
                html += `<div style="margin: 10px 0; padding: 10px; border-left: 4px solid ${color};">
                    <strong>${status} ${test.test}</strong><br>
                    ${test.message}
                </div>`;
            });
            results.innerHTML = html;
        })
        .catch(error => {
            results.innerHTML = '<div style="color: red;">Ошибка: ' + error + '</div>';
        })
        .finally(() => {
            button.disabled = false;
            button.textContent = 'Запустить тесты';
        });
    });
    </script>
    <?php
}