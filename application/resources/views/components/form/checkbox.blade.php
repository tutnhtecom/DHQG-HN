@props([
  'label'         => null,
  'name'          => unique_code(10),
  'id'            => '',
  'value'         => 1,
  'checked'       => false,
  'required'      => false,
  'classes'       => '',
  'label_classes' => '',
  'input_classes' => '',
  'error_classes' => '',
  'error'         => null,
])

@php
  $id = empty($id) ? $name : $id;
@endphp

<div class="text-[15px] {{ $classes }}">
  <div class="form-check flex items-start space-x-2">
    <input
      type="checkbox"
      name="{{ $name }}"
      id="{{ $id }}"
      value="{{ $value }}"
      class="form-check-input mt-1 {{ $input_classes }}"
      {{ $checked ? 'checked' : '' }}
      {{ $required ? 'required' : '' }}
    >
    @if (!empty($label))
      <label
        for="{{ $id }}"
        class="form-check-label cursor-pointer {{ $label_classes }}"
      >
        {{ $label }} {!! $required ? '<span class="star_validate">(*)</span>' : '' !!}
      </label>
    @endif
  </div>

  @if (!empty($error))
    <span
      class="invalid-feedback d-block text-[13px] {{ $error_classes }}"
      role="alert"
    >
      <strong>{{ $error }}</strong>
    </span>
  @endif
</div>
