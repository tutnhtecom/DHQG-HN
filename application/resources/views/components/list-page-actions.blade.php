@php
    $btnClass = [];

    $btnClass[] = 'btn btn-danger btn-add-circle';
    $btnClass[] = 'd-flex justify-content-center align-items-center m-0';
    $btnClass[] = 'js-ajax-ux-request reset-target-modal-form';

    $btnClass[] = isset($page['create_add_modal_button']) ? $page['create_add_modal_button'] : 'edit-add-modal-button';

    $btnClass[] = $page['add_button_classes'] ?? '';
@endphp

<div
  class="col-md-12 col-lg-7 align-self-center text-right {{ $page['list_page_actions_size'] ?? '' }} {{ $page['list_page_container_class'] ?? '' }}"
  id="list-page-actions-container">
  <div id="list-page-actions" class="d-flex justify-content-end">
    <button type="button"
      class="{{ implode(' ', $btnClass) }}"
      data-toggle="modal"
      data-target="#commonModal"
      data-loading-target="commonModalBody"
      data-url="{{ $page['add_modal_create_url'] ?? '' }}"
      data-modal-title="{{ $page['add_modal_title'] ?? '' }}"
      data-action-url="{{ $page['add_modal_action_url'] ?? '' }}"
      data-action-method="{{ $page['add_modal_action_method'] ?? '' }}"
      data-action-ajax-class="{{ $page['add_modal_action_ajax_class'] ?? '' }}"
      data-modal-size="{{ $page['add_modal_size'] ?? '' }}"
      data-action-ajax-loading-target="{{ $page['add_modal_action_ajax_loading_target'] ?? '' }}"
      data-save-button-class="{{ $page['add_modal_save_button_class'] ?? '' }}"
      data-project-progress="0"
      data-modal-max-size="{{ $page['data_modal_max_size'] ?? '' }}"
      style="background-color: #087b40; border-color: #087b40; padding-top: 7px;">
      <i class="ti-plus"></i>
    </button>
  </div>
</div>

