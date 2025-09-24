/**
 *  Pages Authentication
 */

'use strict';
const formAuthentication = document.querySelector('#formAuthentication');

document.addEventListener('DOMContentLoaded', function (e) {
  (function () {
    // Form validation for Add new record
    if (formAuthentication) {
      const fv = FormValidation.formValidation(formAuthentication, {
        fields: {
          username: {
            validators: {
              notEmpty: {
                message: 'Введите логин'
              },
              stringLength: {
                min: 6,
                message: 'Логин должен быть не менее 6 символов'
              }
            }
          },
          email: {
            validators: {
              notEmpty: {
                message: 'Введите ваш email'
              },
              emailAddress: {
                message: 'Введите корректный email',
                requireGlobalDomain: true
              }
            }
          },
          log: {
            validators: {
              notEmpty: {
                message: 'Введите логин или email'
              }
            }
          },
          pwd: {
            validators: {
              notEmpty: {
                message: 'Введите ваш пароль'
              },
              stringLength: {
                min: 6,
                message: 'Пароль должен содержать не менее 6 символов'
              }
            }
          },
          'confirm-password': {
            validators: {
              notEmpty: {
                message: 'Подтвердите пароль'
              },
              identical: {
                compare: function () {
                  return formAuthentication.querySelector('[name="pwd"]').value;
                },
                message: 'Пароль и подтверждение не одинаковы'
              },
              stringLength: {
                min: 6,
                message: 'Пароль должен быть не менее 6 символов'
              }
            }
          },
          terms: {
            validators: {
              notEmpty: {
                message: 'Примите условия использования и политику конфиденциальности'
              }
            }
          }
        },
        plugins: {
          trigger: new FormValidation.plugins.Trigger(),
          bootstrap5: new FormValidation.plugins.Bootstrap5({
            eleValidClass: '',
            rowSelector: '.mb-6'
          }),
          submitButton: new FormValidation.plugins.SubmitButton(),

          defaultSubmit: new FormValidation.plugins.DefaultSubmit(),
          autoFocus: new FormValidation.plugins.AutoFocus()
        },
        init: instance => {
          instance.on('plugins.message.placed', function (e) {
            if (e.element.parentElement.classList.contains('input-group')) {
              e.element.parentElement.insertAdjacentElement('afterend', e.messageElement);
            }
          });
        }
      });
    }

    //  Two Steps Verification
    const numeralMask = document.querySelectorAll('.numeral-mask');

    // Verification masking
    if (numeralMask.length) {
      numeralMask.forEach(e => {
        new Cleave(e, {
          numeral: true
        });
      });
    }
  })();
});
