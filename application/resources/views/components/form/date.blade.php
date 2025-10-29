@props([
  'label'          => null,
  'name'           => unique_code(10),
  'id'             => '',
  'value'          => '',
  'required'       => false,
  'placeholder'    => '',
  'classes'        => '',
  'label_classes'  => '',
  'input_classes'  => '',
  'error_classes'  => '',
  'type'           => 'text',
  'error'          => null,
  'spellcheck'     => 'false',
  'autocorrect'    => 'off',
  'autocapitalize' => 'off',
  'disabled'       => false
])

@php
  $id = empty($id) ? $name : $id;
  $isIdSameName = $id === $name;
@endphp

<div class="text-[15px] form-input-group {{ $classes }}">
  @if(!empty($label))
    <label class="text-left control-label col-form-label required {{ $label_classes }}" for="{{ $id }}" >
      {{ $label }} {!! $required ? '<span class="star_validate">(*)</span>' : '' !!}
    </label>
  @endif
  <div class="position-relative">
    <input
      type="{{ $type }}"
      class="form-control pickadate {{ $input_classes }}"
      id="{{ $id }}"
      name="{{ $name }}"
      value="{{ !empty($value) ? runtimeDate($value) : '' }}"
      {{ $required ? 'required' : '' }}
      {{ $disabled ? 'disabled' : 'readonly' }}
      placeholder="{{ $placeholder }}"
      spellcheck="{{ $spellcheck }}"
      autocorrect="{{ $autocorrect }}"
      autocapitalize="{{ $autocapitalize }}"
      autocomplete="off"
      data-is-id-same-name="{{ $isIdSameName ? 'true' : 'false' }}"
      style="background-color: #fff !important;"
    />
    <input
      class="mysql-date"
      type="hidden"
      id="{{ $id }}"
      name="{{ $name }}"
      value="{{ $value }}"
    >
  </div>
  <span
    class="invalid-feedback d-block text-[13px] font-weight-600 alert-error {{ $error_classes }}"
    style="{{ empty($error) ? 'display:none;' : '' }}"
    role="alert">
    {{ empty($error) ? '' : $error }}
  </span>
</div>
