@props([
    'label' => null,
    'name' => unique_code(10),
    'id' => '',
    'value' => '',
    'required' => false,
    'placeholder' => 'Select file...',
    'classes' => '',
    'label_classes' => '',
    'error_classes' => '',
    'error' => null,
    'disabled' => false,
    'multiple' => false,
    'accept' => '*/*',
])

@php
  $id = $id ?: $name;
  $oldFiles = [];
  if (old($name)) {
      $oldFiles = is_array(old($name)) ? old($name) : [old($name)];
  } elseif ($value) {
      $oldFiles = is_array($value) ? $value : [$value];
  }
@endphp

<div
  class="text-[15px] form-input-group {{ $classes }} file-input-container"
  data-name="{{ $name }}"
>
  <!-- Label -->
  @if ($label)
    <label
      class="d-block text-left control-label col-form-label {{ $required ? 'required' : '' }} {{ $label_classes }}"
    >
      {{ $label }} {!! $required
          ? '<span class="star_validate text-red-500">(*)</span>'
          : '' !!}
    </label>
  @endif

  <div class="form-file-select-area">
    <!-- Input file ẩn -->
    <input
      type="file"
      class="file-input-hidden hidden"
      name="{{ $name }}{{ $multiple ? '[]' : '' }}"
      accept="{{ $accept }}"
      {{ $multiple ? 'multiple' : '' }}
      {{ $disabled ? 'disabled' : '' }}
    />

    <!-- Nút chọn file -->
    <button
      type="button"
      class="file-input-btn btn btn-outline-primary text-sm px-2 py-1 rounded-md border border-gray-300 hover:bg-gray-50 flex-center"
      {{ $disabled ? 'disabled' : '' }}
    >
      <i class="ti-clip mr-1"></i>
      {{ $placeholder }}
    </button>

    <!-- Danh sách file -->
    <div class="file-list mt-2 space-y-2">
      <!-- File cũ -->
      @foreach ($oldFiles as $oldFile)
        @if ($oldFile && file_exists(public_path('storage/' . $oldFile)))
          @php
            $filePath = asset('storage/' . $oldFile);
            $fileName = basename($oldFile);
            $ext = strtolower(pathinfo($oldFile, PATHINFO_EXTENSION));
            $isImage = in_array($ext, [
                'jpg',
                'jpeg',
                'png',
                'gif',
                'webp',
                'svg',
            ]);
          @endphp
          <div
            class="file-item-old flex items-center justify-between p-3 bg-gray-50 rounded-lg border"
            data-path="{{ $oldFile }}"
          >
            <div class="flex items-center space-x-3 flex-1 min-w-0">
              @if ($isImage)
                <img
                  src="{{ $filePath }}"
                  class="w-12 h-12 object-cover rounded border"
                >
              @else
                <div
                  class="w-12 h-12 bg-blue-100 rounded flex items-center justify-center"
                >
                  <i class="ti-file text-blue-600"></i>
                </div>
              @endif
              <div class="flex-1 min-w-0">
                <p class="text-sm font-medium text-gray-900 truncate">
                  {{ $fileName }}
                </p>
                <p class="text-xs text-gray-500">Đã tải lên trước</p>
              </div>
            </div>
            <div class="flex space-x-2">
              <a
                href="{{ $filePath }}"
                target="_blank"
                class="text-blue-600 hover:text-blue-800"
              >
                <i class="ti-eye"></i>
              </a>
              @if (!$disabled)
                <button
                  type="button"
                  class="file-remove-old text-red-600 hover:text-red-800"
                >
                  <i class="ti-trash"></i>
                </button>
                <input
                  type="hidden"
                  name="{{ $name }}_old[]"
                  value="{{ $oldFile }}"
                >
              @endif
            </div>
          </div>
        @endif
      @endforeach
    </div>

    <!-- Không có file -->
    <div
      class="mt-2 text-sm text-gray-500 no-file-message"
      style="{{ count($oldFiles) > 0 ? 'display:none' : '' }}"
    >
      {{ __('lang.no_files_selected') }}
    </div>
  </div>

  <!-- Lỗi -->
  @if ($error)
    <span
      class="invalid-feedback d-block text-[13px] font-weight-600 text-red-600 mt-1 {{ $error_classes }}"
    >
      {{ $error }}
    </span>
  @endif
</div>
