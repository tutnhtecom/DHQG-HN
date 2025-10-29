@props([
    'label' => null,
    'name' => unique_code(10),
    'id' => '',
    'options' => [], // Array['value' => 'label']
    'value' => '',
    'required' => false,
    'placeholder' => null,
    'placeholder_value' => '',
    'classes' => '',
    'label_classes' => '',
    'select_classes' => '',
    'error_classes' => '',
    'error' => null,
])

@php
    $id = empty($id) ? $name : $id;
    $isIdSameName = $id === $name;
    // dd($options);
@endphp

<div class="text-[15px] form-input-group {{ $classes }}">
    @if (!empty($label))
        <label
            class="text-left control-label col-form-label required {{ $label_classes }}"
            for="{{ $id }}"
        >
            {{ $label }} {!! $required ? '<span class="star_validate">(*)</span>' : '' !!}
        </label>
    @endif
    <div class="position-relative">
        <select
            class="form-control {{ $select_classes }}"
            id="{{ $id }}"
            name="{{ $name }}"
            data-is-id-same-name="{{ $isIdSameName ? 'true' : 'false' }}"
            {{ $required ? 'required' : '' }}
        >
            {!! $placeholder ? "<option value='$placeholder_value'>$placeholder</option>" : '' !!}
            @foreach ($options as $option_value => $option_label)
                <option
                    value="{{ $option_value }}"
                    {{ $option_value == $value ? 'selected' : '' }}
                >
                    {{ $option_label }}
                </option>
            @endforeach
        </select>
    </div>
    <span
        class="invalid-feedback d-block text-[13px] font-weight-600 alert-error {{ $error_classes }}"
        style="{{ empty($error) ? 'display:none;' : '' }}"
        role="alert"
    >
        {{ empty($error) ? '' : $error }}
    </span>
</div>
