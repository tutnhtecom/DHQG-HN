/**
 * File Input Component - jQuery version
 * Dùng chung cho mọi <x-file-input>
 * Không duplicate khi render nhiều lần
 */
(function ($) {
  'use strict';

  if (window.FileInputComponent) {
    return;
  }

  window.FileInputComponent = {
    init: function () {
      $(document).on('change', '.file-input-hidden', this.handleFileSelect.bind(this));
      $(document).on('click', '.file-input-btn', this.triggerFileInput.bind(this));
      $(document).on('click', '.file-remove', this.removeFile.bind(this));
      $(document).on('click', '.file-remove-old', this.removeOldFile.bind(this));
    },

    triggerFileInput: function (e) {
      e.preventDefault();
      const $btn = $(e.currentTarget);
      $btn.closest('.file-input-container').find('.file-input-hidden').click();
    },

    handleFileSelect: function (e) {
      const $input = $(e.target);
      const $container = $input.closest('.file-input-container');
      const files = Array.from($input[0].files);
      const isMultiple = $input.attr('multiple') === 'multiple';

      let $list = $container.find('.file-list');
      if ($list.length === 0) {
        $list = $('<div class="file-list mt-2 space-y-2"></div>');
        $container.append($list);
      }

      if (!isMultiple) {
        $list.empty();
      }

      files.forEach(file => {
        const $item = $(`
          <div class="file-item flex items-center justify-between p-2 bg-green-50 border border-green-200 rounded">
            <div class="flex items-center space-x-2 flex-1 min-w-0">
              <i class="ti-file text-green-600 text-md" style="font-size: 26px;"></i>
              <div class="flex-1 min-w-0">
                <p class="text-sm font-medium truncate">${file.name}</p>
                <p class="text-xs text-gray-500">${this.formatSize(file.size)}</p>
              </div>
            </div>
            <button type="button" class="file-remove text-red-600 hover:text-red-800 flex-center">
              <i class="ti-close" style="font-size: 12px"></i>
            </button>
          </div>
        `);
        $item.data('file', file);
        $list.append($item);
      });

      if (files.length) {
        $('.no-file-message').hide();
      } else {
        $('.no-file-message').show();
      }

      // Reset input để chọn lại cùng file
      $input.val('');
    },

    removeFile: function (e) {
      e.preventDefault();

      const $target = $(e.currentTarget);
      const $container = $target.closest('.file-input-container');

      $target.closest('.file-item').remove();
      this.updateInputFiles($container);
    },

    removeOldFile: function (e) {
      e.preventDefault();
      const $item = $(e.currentTarget).closest('.file-item-old');
      const path = $item.data('path');
      const $container = $item.closest('.file-input-container');
      const name = $container.data('name');

      // Thêm input ẩn để gửi về server
      const $hidden = $(`<input type="hidden" name="${name}_remove[]">`).val(path);
      $container.append($hidden);

      $item.remove();
    },

    updateInputFiles: function ($container) {
      const $input = $container.find('.file-input-hidden');
      if (!$input.length) {
        return;
      }

      const $items = $container.find('.file-item');
      const dt = new DataTransfer();

      $items.each(function () {
        const file = $(this).data('file');
        if (file instanceof File) {
          dt.items.add(file);
        }
      });

      $input[0].files = dt.files;

      if (!$items.length) {
        $('.no-file-message').show();
      } else {
        $('.no-file-message').hide();
      }
    },

    formatSize: function (bytes) {
      if (bytes === 0) return '0 Bytes';
      const k = 1024;
      const sizes = ['Bytes', 'KB', 'MB', 'GB'];
      const i = Math.floor(Math.log(bytes) / Math.log(k));
      return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }
  };

  // Khởi động khi DOM ready
  $(function () {
    window.FileInputComponent.init();
  });

})(jQuery);
