jQuery(document).ready(function($) {
    let authToken = null;
    let statusCheckInterval = null;
    const submitBtn = document.querySelector('.submit-btn');
    const initialText = submitBtn.textContent;

    // Обработка клика на кнопку авторизации
    $('.tg-button').on('click', function() {
        const href = $(this).attr('href') || '';
        const startMatch = href.match(/start=([^&]+)/);
        const startValue = startMatch ? decodeURIComponent(startMatch[1]) : '';
        authToken = startValue;

        submitBtn.disabled = true;
        submitBtn.textContent = 'Ожидание входа через Telegram...';

        startStatusCheck()
    });

    /**
     * Запуск проверки статуса авторизации
     */
    function startStatusCheck() {
        if (!authToken) return;

        statusCheckInterval = setInterval(function() {
            checkAuthStatus();
        }, 2000); // Проверяем каждые 2 секунды

        // Автоматическая остановка через 10 минут
        setTimeout(function() {
            stopStatusCheck();
            showError('Время ожидания авторизации истекло');
        }, 600000);
    }

    /**
     * Остановка проверки статуса
     */
    function stopStatusCheck() {
        if (statusCheckInterval) {
            clearInterval(statusCheckInterval);
            statusCheckInterval = null;
        }
    }

    /**
     * Проверка статуса авторизации
     */
    function checkAuthStatus() {
        if (!authToken) return;
        
        $.ajax({
            url: 'https://bot.sourctech.ru/wp-json/telegram-auth/v1/status/' + authToken,
            type: 'GET',
            success: function(response) {
                if (response.status === 'success') {
                    stopStatusCheck();
                    showSuccess('Авторизация успешна! Перенаправляем...');

                    setTimeout(function() {
                        submitBtn.disabled = false;
                        submitBtn.textContent = initialText;
                    }, 2000);
                    
                    setTimeout(function() {
                        window.location = response.redirect;
                    }, 1000);
                }
            },
            error: function(xhr) {
                if (xhr.status === 404) {
                    stopStatusCheck();
                    showError('Недействительный токен авторизации');
                    submitBtn.disabled = false;
                    submitBtn.textContent = initialText;
                } else if (xhr.status === 410) {
                    stopStatusCheck();
                    showError('Время авторизации истекло');
                    submitBtn.disabled = false;
                    submitBtn.textContent = initialText;
                }
            }
        });
    }

    /**
     * Показать сообщение об ошибке
     */
    function showError(message) {
        $('#telegram-auth-status').html('<p class="error">' + message + '</p>');
        $('#telegram-auth-btn').show();
        setTimeout(function() {
            $('#telegram-auth-status').hide();
        }, 3000);
    }

    /**
     * Показать сообщение об успехе
     */
    function showSuccess(message) {
        $('#telegram-auth-status').html('<p class="success">' + message + '</p>');
    }

    // Автоматическое отображение кнопки авторизации для незарегистрированных пользователей
    if (!$('body').hasClass('logged-in')) {
        // Добавляем кнопку в навигацию или другое подходящее место
        addAuthButtonToNavigation();
    }

    /**
     * Добавление кнопки авторизации в навигацию
     */
    function addAuthButtonToNavigation() {
        // Ищем подходящее место для кнопки (меню, хедер и т.д.)
        const targetSelectors = [
            '.site-header .menu',
            '.main-navigation ul',
            '.primary-menu',
            '.header-navigation',
            '.site-navigation ul'
        ];

        let buttonAdded = false;

        targetSelectors.forEach(function(selector) {
            if (!buttonAdded && $(selector).length) {
                $(selector).append('<li class="telegram-auth-nav-item"><a href="#" id="nav-telegram-auth">Войти через Telegram</a></li>');
                buttonAdded = true;
            }
        });

        // Если не удалось добавить в навигацию, добавляем плавающую кнопку
        /*
        if (!buttonAdded) {
            $('body').append('<div class="telegram-auth-floating-btn"><button id="floating-telegram-auth">TG</button></div>');
        }
        */
        // Обработчики для новых кнопок
        $('#nav-telegram-auth, #floating-telegram-auth').on('click', function(e) {
            e.preventDefault();
            $('#telegram-auth-modal').fadeIn();
        });
    }
});
