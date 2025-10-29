@props([
  'label'            => null,
  'name'             => unique_code(10),
  'id'               => '',
  'value'            => '',
  'required'         => false,
  'placeholder'      => '',
  'classes'          => '',
  'label_classes'    => '',
  'textarea_classes' => '',
  'error_classes'    => '',
  'rows'             => 3,
  'error'            => null,
  'spellcheck'       => 'false',
  'autocorrect'      => 'off',
  'autocapitalize'   => 'off',
])

@php
  $id = empty($id) ? $name : $id;
  $isIdSameName = $id === $name;
@endphp

<div class="text-[15px] form-input-group {{ $classes }}">
  @if(!empty($label))
    <label class="text-left control-label col-form-label required {{ $label_classes }}" for="{{ $id }}">
      {{ $label }} {!! $required ? '<span class="star_validate">(*)</span>' : '' !!}
    </label>
  @endif
  <div class="position-relative d-flex">
    <textarea
      class="form-control {{ $textarea_classes }}"
      name="{{ $name }}"
      id="{{ $id }}"
      rows="{{ $rows }}"
      {{ $required ? 'required' : '' }}
      placeholder="{{ $placeholder }}"
      spellcheck="{{ $spellcheck }}"
      autocorrect="{{ $autocorrect }}"
      autocapitalize="{{ $autocapitalize }}"
      data-is-id-same-name="{{ $isIdSameName ? 'true' : 'false' }}"
    >{{ $value }}</textarea>
  </div>
  <span
    class="invalid-feedback d-block text-[13px] font-weight-600 alert-error {{ $error_classes }}"
    style="{{ empty($error) ? 'display:none;' : '' }}"
    role="alert">
    {{ empty($error) ? '' : $error }}
  </span>
</div>
