@props([
    'label' => null,
    'name' => unique_code(10),
    'id' => '',
    'value' => '',
    'required' => false,
    'placeholder' => '',
    'classes' => '',
    'group_classes' => '',
    'label_classes' => '',
    'input_classes' => '',
    'error_classes' => '',
    'error' => null,
    'spellcheck' => 'false',
    'autocorrect' => 'off',
    'autocapitalize' => 'off',
    'options' => [], // Array<value => label>
])

@php
    $id = empty($id) ? $name : $id;
    $isIdSameName = $id === $name;
@endphp

<div class="text-[15px] form-input-group {{ $classes }}">
    @if (!empty($label))
        <label class="text-left control-label col-form-label required {{ $label_classes }}" for="{{ $id }}">
            {{ $label }} {!! $required ? '<span class="star_validate">(*)</span>' : '' !!}
        </label>
    @endif
    <div class="position-relative {{ $group_classes }}">
        {{-- Cái này để label cùng radio cùng hàng với nhau --}}
        @if (!empty($label_classes))
            <label class="text-left control-label col-form-label required {{ $label_classes }}" for="{{ $id }}">
                {{ $label_classes }} {!! $required ? '<span class="star_validate">(*)</span>' : '' !!}
            </label>
        @endif
        @foreach ($options as $optionValue => $optionLabel)
            @php
                $optionId = $id . '_' . preg_replace('/[^a-zA-Z0-9]/', '_', $optionValue);
            @endphp
            <div class="x-checkbox">
                <input name="{{ $name }}" type="radio" id="{{ $optionId }}" value="{{ $optionValue }}"
                    class="with-gap radio-col-green {{ $input_classes }}"
                    data-is-id-same-name="{{ $isIdSameName ? 'true' : 'false' }}"
                    {{ $value == $optionValue ? 'checked' : '' }}>
                <label for="{{ $optionId }}"></label>
                <label for="{{ $optionId }}" class="font-weight-500"
                    style="cursor: pointer">{{ $optionLabel }}</label>
            </div>
        @endforeach
    </div>
    <span class="invalid-feedback d-block text-[13px] font-weight-600 alert-error {{ $error_classes }}"
        style="{{ empty($error) ? 'display:none;' : '' }}" role="alert">
        {{ empty($error) ? '' : $error }}
    </span>
</div>
