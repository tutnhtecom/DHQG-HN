@props([
  'type' => 'button',
  'variant' => 'info',
  'classes' => '',
  'url' => '',
  'actionUrl' => '',
  'target' => '#commonModal',
  'loadingTarget' => 'commonModalBody',
  'actionMethod' => 'PUT',
  'modalTitle' => 'Modal'
])

@php
  $isButtonOpenModal = !empty($url);
  $attrs = $attributes->except([
    'type', 'variant', 'classes', 'url', 'actionUrl',
    'target', 'loadingTarget', 'actionMethod', 'modalTitle'
  ]);
@endphp

<button
  type="{{ $type }}"
  class="d-flex btn btn-rounded-x btn-{{ $variant }} {{ $isButtonOpenModal ? 'edit-add-modal-button js-ajax-ux-request' : '' }} {{ $classes }}"
  @if ($isButtonOpenModal)
    data-toggle="modal"
    data-url="{{ $url }}"
    data-action-url="{{ $actionUrl }}"
    data-target="{{ $target }}"
    data-loading-target="{{ $loadingTarget }}"
    data-action-method="{{ $actionMethod }}"
    data-modal-title="{{ $modalTitle }}"    
  @endif
  {!! $attrs !!}
  >{{ $slot }}</button>
