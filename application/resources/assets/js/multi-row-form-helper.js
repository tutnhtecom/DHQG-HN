class MultiRowFormHelper {
  #generateHtml(slot) {
    return `<div class="multi-row-container" data-row-count="1">
      <div class="multi-row-item" data-row-index="0">
        <div class="row align-items-center">
          <div class="col pr-0">
            ${slot}
          </div>
          <div class="col-auto d-flex flex-column multi-row-item__action">
            <button type="button" class="btn btn-danger btn-sm remove-row" disabled>
              <i class="ti-minus"></i>
            </button>
            <button type="button" class="btn btn-primary btn-sm add-row">
              <i class="ti-plus"></i>
            </button>
          </div>
        </div>
      </div>
    </div>`;
  }

  #updateRowCount(el) {
    const container = $(el).find('.multi-row-container');
    const count = container.find('.multi-row-item').length;
    container.attr('data-row-count', count);
  }

  #reindexRows(el) {
    const container = $(el).find('.multi-row-container');
    container.find('.multi-row-item').each(function (index) {
      $(this).attr('data-row-index', index);
      $(this).find('input, select, textarea').each(function () {
        const name = $(this).attr('name');
        if (name) {
          $(this).attr('name', name.replace(/\[\d+\]/, '[' + index + ']'));
        }
      });
    });
  }

  #addRow($currentRow) {
    const container = $currentRow.closest('.multi-row-container');
    const template = $currentRow.clone();
    const newIndex = container.find('.multi-row-item').length;

    template.attr('data-row-index', newIndex);

    template.find('input, select, textarea').each(function () {
      const name = $(this).attr('name');

      if (!name) {
        return;
      }

      const id = $(this).attr('id');
      const isIdSameName = $(this).attr('data-is-id-same-name') === 'true';
      const newName = name.replace(/\[\d+\]/, '[' + newIndex + ']');

      $(this).attr('name', newName);
      $(this).val('');

      if (isIdSameName) {
        // Nếu isIdSameName = true, set id và for giống với name
        $(this).attr('id', newName);
        $(this).closest('.form-input-group').find(`label[for="${id}"]`).attr('for', newName);
      } else if (id) {
        // Nếu isIdSameName = false và có id
        let newId;
        const indexMatch = id.match(/_index_(\d+)$/);

        if (indexMatch) {
          // Nếu id kết thúc bằng _index_number, thay number bằng newIndex
          newId = id.replace(/_index_\d+$/, '_index_' + newIndex);
        } else {
          // Nếu không, thêm _index_newIndex vào cuối
          newId = id + '_index_' + newIndex;
        }

        $(this).attr('id', newId);
        $(this).closest('.form-input-group').find(`label[for="${id}"]`).attr('for', newId);
      }
    });

    // Clear and hide all existing error messages first
    template.find('.alert-error').empty().hide();
    $currentRow.after(template);

    if (container.find('.multi-row-item').length > 1) {
      container.find('.remove-row').prop('disabled', false);
    }

    this.#updateRowCount(self);
  }

  init() {
    const classInstance = this;

    $('.multi-row-form:not(.initialized)').each(function () {
      $(this).addClass('initialized');

      const children = $(this).children();
      if (children.length === 0) {
        return;
      }

      const newNode = classInstance.#generateHtml($(this)[0].innerHTML);
      const $newNode = $(newNode);

      // Xử lý id và for của label cho row đầu tiên
      const els = [
        '.multi-row-item[data-row-index="0"] input',
        '.multi-row-item[data-row-index="0"] select',
        '.multi-row-item[data-row-index="0"] textarea',
      ];
      $newNode.find(els.join(', ')).each(function () {
        const $input = $(this);
        const id = $input.attr('id');
        if (!id) {
          return;
        }

        const $parentLabel = $input.closest('.form-input-group').find('> label[for="' + id + '"]');
        if (!$parentLabel.length || id !== $parentLabel.attr('for')) {
          return;
        }

        const isIdSameName = $input.attr('data-is-id-same-name') === 'true';
        if (isIdSameName) {
          return;
        }

        const newId = id + '_index_0';
        $input.attr('id', newId);
        $parentLabel.attr('for', newId);
      });

      $(this).html($newNode);

      const container = $(this).find('.multi-row-container');
      const self = this;

      $(this).on('click', '.add-row', function () {
        const currentRow = $(this).closest('.multi-row-item');
        classInstance.#addRow(currentRow);
      });

      $(this).on('click', '.remove-row', function () {
        $(this).closest('.multi-row-item').remove();
        classInstance.#updateRowCount(self);
        classInstance.#reindexRows(self);

        if (container.find('.multi-row-item').length === 1) {
          container.find('.remove-row').prop('disabled', true);
        }
      });

      let defaultValue = $(this).attr('data-default-value') || '[]';
      try {
        defaultValue = JSON.parse(defaultValue);
      } catch (e) {
        console.log(e)
        defaultValue = [];
      }

      if (Array.isArray(defaultValue) && defaultValue.length > 0) {
        for (let i = 1; i < defaultValue.length; i++) {
          classInstance.#addRow(container.find('.multi-row-item').last());
        }

        classInstance.#reindexRows(self);

        container.find('.multi-row-item').each(function (index) {
          const data = defaultValue[index];
          $(this).find('input, select, textarea').each(function () {
            const name = $(this).attr('name');
            if (name) {
              let keyMatchDot = name.match(/\[(\d+)\]\[(.+)\]/);
              let keyMatchNoDot = name.match(/\[(\d+)\]/);

              if (keyMatchDot && typeof data === 'object') {
                const key = keyMatchDot[2];
                if (data.hasOwnProperty(key)) {
                  $(this).val(data[key]);
                }
              } else if (keyMatchNoDot && !name.includes('.')) {
                $(this).val(data);
              }
            }
          });
        });
      }
    });

    if (typeof autosize !== 'undefined') {
      autosize(document.querySelectorAll('textarea.auto-resize'));
    }
  }
}

if (typeof window.initMultiRowForm === 'undefined') {
  window.multiRowForm = new MultiRowFormHelper();
}

/**
 * Demo Usage:
 * HTML:
 * <div class="multi-row-form" data-default-value='[{"name":"viet1","number":"12345"},{"name":"viet2","number":"22222"}]'>
 *   <div class="row">
 *     <div class="col-lg-6 col-md-6">
 *       <label class="text-left control-label col-form-label required">Tên tài khoản *</label>
 *       <div>
 *         <input type="text" class="form-control form-control-sm" name="account[0].name" required
 *           placeholder="Nhập Thông tin tài khoản">
 *       </div>
 *     </div>
 *     <div class="col-lg-6 col-md-6">
 *       <label class="text-left control-label col-form-label required">Số tài khoản *</label>
 *       <div>
 *         <input type="text" class="form-control form-control-sm" name="account[0].number" required
 *           placeholder="Nhập Thông tin tài khoản">
 *       </div>
 *     </div>
 *   </div>
 * </div>
 */
