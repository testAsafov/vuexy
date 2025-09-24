document.addEventListener('DOMContentLoaded', function (e) {
  (function () {
    const form = document.querySelector('#create-article-form');
    const submitBtns = Array.from(form.querySelectorAll('.submit-btn'))
    const tags = form.querySelector('[name="articleTags"]');

    const fv = FormValidation.formValidation(form, {
      fields: {
        title: {
          validators: {
            notEmpty: {
              message: 'Пожалуйста, озаглавьте статью'
            }
          }
        },
        articleTags: {
          validators: {
            notEmpty: {
              message: 'Пожалуйста, выберите язык статьи'
            }
          }
        },
        language: {
          validators: {
            notEmpty: {
              message: 'Пожалуйста, выберите язык статьи'
            }
          }
        },
        country: {
          validators: {
            notEmpty: {
              message: 'Пожалуйста, выберите cтрану'
            }
          }
        },
      },
      plugins: {
        trigger: new FormValidation.plugins.Trigger(),
        submitButton: new FormValidation.plugins.SubmitButton(),
        autoFocus: new FormValidation.plugins.AutoFocus(),
        bootstrap5: new FormValidation.plugins.Bootstrap5({
          eleValidClass: '',
          rowSelector: '.mb-6'
        }),
      }
    });

    // Tagify
    let createArticleTagify = new Tagify(tags, {
      maxTags: 3
    });
    tags.addEventListener('change', onChange);
    function onChange() {
      fv.revalidateField('articleTags');
    }

    // Submit
    let isSubmitting = false;

    fv.on('core.form.valid', function () {
      if (isSubmitting) return;

      submitBtns.forEach(function (sb) {
        sb.disabled = true
        sb.textContent = 'Создание...'
      })
      isSubmitting = true;

      form.submit();
    });
  })();
});                  