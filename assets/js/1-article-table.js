/**
 * app-ecommerce-order-list Script
 */

'use strict';

// Datatable (jquery)

$(function () {
  $.ajax({
    url: '/wp-admin/admin-ajax.php',
    type: 'POST',
    data: {
      action: 'get_articles_json'
    },
    succes: (res) => {
      console.log(res)
    },
    error: (err) => {
      console.log(err);
    }
  })

  let borderColor, bodyBg, headingColor;

  if (isDarkStyle) {
    borderColor = config.colors_dark.borderColor;
    bodyBg = config.colors_dark.bodyBg;
    headingColor = config.colors_dark.headingColor;
  } else {
    borderColor = config.colors.borderColor;
    bodyBg = config.colors.bodyBg;
    headingColor = config.colors.headingColor;
  }

  let dt_order_table = $('.datatables-order');

  let statusObj = {
    0: { title: 'В очереди', class: 'bg-label-warning' },
    1: { title: 'Обработка', class: 'bg-label-blue' },
    2: { title: 'Готово', class: 'bg-label-success' },
    3: { title: 'Ошибка', class: 'bg-label-danger' },
    4: { title: 'Недостаточно денег', class: 'bg-label-pink' },
  };

  if (dt_order_table.length) {
    const dt_products = dt_order_table.DataTable({
      ajax: {
        url: '/wp-admin/admin-ajax.php',
        type: 'POST',
        data: {
          action: 'get_articles_json'
        },
        dataSrc: (json) => {
          const noDataBlock = document.getElementById('no-data-block');
          const tableWrapper = document.getElementById('table-wrapper');

          console.log(json);
          

          if (json.data.length === 0) {
            noDataBlock.classList.remove('none');
          } else {
            tableWrapper.classList.remove('none');
          }
          
          return json.data;
        }
      },
      // ajax: assetsPath + 'json/1-article.json', // JSON file to add data
      columns: [
        // columns according to JSON
        { data: 'id' },
        // { data: 'id' },
        { data: 'ID' },
        { data: 'статья' },
        { data: 'язык' },
        { data: 'регион' },
        { data: 'дата' },
        { data: 'статус' },
        { data: '' }
      ],
      columnDefs: [
        {
          // For Responsive
          targets: 0,
          orderable: false,
          className: 'control',
          searchable: false,
          responsivePriority: 2,
          render: function (data, type, full, meta) {
            return '';
          }
        },
        {
          // ID
          targets: 1,
          render: function (data, type, full, meta) {
            var $id = full['id'];
            return '<span>' + $id + '</span>';
          }
        },
        {
          // Title
          targets: 2,
          render: function (data, type, full, meta) {
            var $article_name = full['title'];
            return '<span>' + $article_name + '</span>';
          }
        },
        {
          // Language
          targets: 3,
          render: function (data, type, full, meta) {
            var $language = full['language'];
            return '<span>' + $language + '</span>';
          }
        },
        {
          // Region
          targets: 4,
          render: function (data, type, full, meta) {
            var $region = full['region'];
            return '<span>' + $region + '</span>';
          }
        },
        {
          // Date
          targets: 5,
          render: function (data, type, full, meta) {
            var $date = full['date'];
            return '<span>' + $date + '</span>';
          }
        },
        {
          // Status
          targets: -2,
          render: function (data, type, full, meta) {
            let $status = full['status'];
            return `<span class="badge px-2 ${statusObj[$status].class}">${statusObj[$status].title}</span>`
          }
        },
        {
          // Actions
          targets: -1,
          title: 'действия',
          searchable: false,
          orderable: false,
          render: function (data, type, full, meta) {
            let id = full['id'];
            let result = full['result'];

            let downloadBtn = result
              ? `<a
                  download
                  href="${result}"
                  data-bs-toggle="tooltip"
                  class="btn btn-icon btn-text-secondary waves-effect waves-light rounded-pill"
                  data-bs-placement="top"
                  title="Скачать">
                  <i class="ti ti-file-download mx-2 ti-md"></i>
                </a>`
              : '';
            let deleteBtn = `<button
                              data-id=${id}
                              data-bs-toggle="tooltip"
                              class="delete-record btn btn-icon btn-text-secondary waves-effect waves-light rounded-pill"
                              data-bs-placement="top"
                              title="Удалить">
                              <i class="ti ti-trash mx-2 ti-md"></i>
                            </button>`;

            return `<div class="d-flex align-items-center justify-content-center">${downloadBtn}${deleteBtn}</div>`;
          }
        },
        {
          targets: '_all',
          className: 'dt-center'
        }
      ],
      order: [3, 'asc'], //set any columns order asc/desc
      dom:
        '<"card-header py-0 d-flex flex-column flex-md-row align-items-center"<f><"d-flex align-items-center justify-content-md-end gap-2 justify-content-center"l<"dt-action-buttons"B>>' +
        '>t' +
        '<"row mx-1"' +
        '<"col-sm-12 col-md-6"i>' +
        '<"col-sm-12 col-md-6"p>' +
        '>',
      lengthMenu: [10, 40, 60, 80, 100], //for length of menu
      language: {
        sLengthMenu: '_MENU_',
        search: '',
        searchPlaceholder: 'Search Order',
        info: 'Отображение _END_ статей из _TOTAL_',
        paginate: {
          next: '<i class="ti ti-chevron-right ti-sm"></i>',
          previous: '<i class="ti ti-chevron-left ti-sm"></i>'
        }
      },
      // Buttons with Dropdown
      buttons: [
        {
          className: 'btn btn-primary waves-effect waves-light ms-4',
          text: 'Создать статью',
          action: () => {
            window.location.href = '/create-article'
          }
        }
      ],
      // For responsive popup
      responsive: {
        details: {
          display: $.fn.dataTable.Responsive.display.modal({
            header: function (row) {
              var data = row.data();
              return data['title'];
            }
          }),
          type: 'column',
          renderer: function (api, rowIdx, columns) {
            var data = $.map(columns, function (col, i) {
              return col.title !== '' // ? Do not show row in modal popup if title is blank (for check box)
                ? '<tr data-dt-row="' +
                col.rowIndex +
                '" data-dt-column="' +
                col.columnIndex +
                '">' +
                '<td>' +
                col.title +
                ':' +
                '</td> ' +
                '<td>' +
                col.data +
                '</td>' +
                '</tr>'
                : '';
            }).join('');

            return data ? $('<table class="table"/><tbody />').append(data) : false;
          }
        }
      }
    });
    $('.dataTables_length').addClass('ms-n2');
    $('.dt-action-buttons').addClass('pt-0');
    $('.dataTables_filter').addClass('ms-n3 mb-0 mb-md-6');

    // Delete Record
    $(document).on('click', '.delete-record', function () {
      const id = $(this).data('id');

      $.ajax({
        url: '/wp-admin/admin-ajax.php',
        type: 'POST',
        data: {
          action: 'delete_article',
          id: id
        },
        success: function (response) {
          if (response.success) {
            $('.datatables-order').DataTable().ajax.reload();
            const popup = document.querySelector('.dtr-bs-modal');
            const btnClose = popup.querySelector('.btn-close');
            btnClose.click();
          } else {
            alert('Ошибка при удалении');
            console.error(response);
          }
        },
        error: function (xhr, status, error) {
          console.error('AJAX Error:', error);
          alert('Произошла ошибка');
        }
      })
    });
  }

  // Filter form control to default size
  // ? setTimeout used for multilingual table initialization
  setTimeout(() => {
    $('.dataTables_filter .form-control').removeClass('form-control-sm');
    $('.dataTables_length .form-select').removeClass('form-select-sm');
  }, 300);
});