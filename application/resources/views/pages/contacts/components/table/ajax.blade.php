@foreach ($contacts as $contact)
    @php
        $first_name = isset($contact->first_name) ? $contact->first_name : ' ' ;
        $last_name  = isset($contact->last_name) ? $contact->last_name : ' ' ;
        $full_name  = $first_name . ' ' . $last_name;
    @endphp
    <!--each row-->
    <tr id = "contact_{{ $contact->id }}">
        @if (config('visibility.contacts_col_checkboxes'))
            <td
                class = "contacts_col_checkbox checkitem"
                id    = "contacts_col_checkbox_{{ $contact->id }}"
            >
                <span class = "list-checkboxes display-inline-block w-px-20">
                    <input
                        type                         = "checkbox"
                        id                           = "listcheckbox-contacts-{{ $contact->id }}"
                        name                         = "ids[{{ $contact->id }}]"
                        class                        = "listcheckbox listcheckbox-contacts filled-in chk-col-light-blue"
                        data-actions-container-class = "contacts-checkbox-actions-container"
                        {{ runtimeDisabledContactsChecboxes($contact->account_owner) }}
                    >
                    <label for = "listcheckbox-contacts-{{ $contact->id }}"></label>
                </span>
            </td>
        @endif
        
        <td 
            class = "contacts_col_first_name"
            id    = "contacts_col_first_name_{{ $contact->id }}">            
            <span class = "user-avatar-container">
                <img
                  src   = "{{ $contact->avatar_filename ?? $contact->avatar}}"
                  alt   = "{{ $contact->avatar_filename ?? $contact->avatar}}"
                  class = "img-circle avatar-xsmall"
                >
                @if ($contact->is_online)
                    <span
                        class       = "online-status bg-success"
                        data-toggle = "tooltip"
                        title       = "{{ cleanLang(__('lang.user_is_online')) }}"
                    ></span>
                @endif
            </span>
            <span>{{ $full_name ?? '' }}</span>            
        </td>      

        <td class = "team_col_email">
             {{ $contact->email ?? '' }}            
        </td>

        <td class = "team_col_phone">
             {{ $contact->phone ?? '' }}            
        </td>
        
        <td class = "team_col_position">
             {{ $contact->position ?? '' }}            
        </td>

        <td class = "team_col_created_at">
             {{ isset($contact->created) ? convertDatetime($contact->created, 'd/m/Y H:i') : '' }}            
        </td>
        
        {{-- Các action --}}
        @if (config('visibility.action_column'))
            <td
                class = "contacts_col_action actions_column"
                id    = "contacts_col_action_{{ $contact->id }}"
            >
                <!--action button-->
                <span class = "list-table-action dropdown font-size-inherit">
                    <!--delete-->
                    @if (config('visibility.action_buttons_delete') == 'show' && $contact->account_owner == 'no')
                        <button
                            type               = "button"
                            title              = "{{ cleanLang(__('lang.delete')) }}"
                            class              = "data-toggle-action-tooltip btn btn-outline-danger btn-circle btn-sm confirm-action-danger"
                            data-confirm-title = "{{ cleanLang(__('lang.delete_user')) }}"
                            data-confirm-text  = "{{ cleanLang(__('lang.are_you_sure')) }}"
                            data-ajax-type     = "DELETE"
                            data-url           = "{{ url('/') }}/users/{{ $contact->id }}"
                        >
                            <i class = "sl-icon-trash"></i>
                        </button>
                    @else                        
                        <span
                            class       = "btn btn-outline-default btn-circle btn-sm disabled {{ runtimePlaceholdeActionsButtons() }}"
                            data-toggle = "tooltip"
                            title       = "{{ cleanLang(__('lang.actions_not_available')) }}"
                        ><i class       = "sl-icon-trash"></i></span>
                    @endif
                    <!--edit-->
                    @if (config('visibility.action_buttons_edit'))
                        <button
                            type                            = "button"
                            title                           = "{{ cleanLang(__('lang.edit')) }}"
                            class                           = "data-toggle-action-tooltip btn btn-outline-success btn-circle btn-sm edit-modal-button js-ajax-ux-request reset-target-modal-form"
                            data-toggle                     = "modal"
                            data-target                     = "#commonModal"
                            data-url                        = "{{ urlResource('/users/' . $contact->id . '/edit') }}"
                            data-loading-target             = "commonModalBody"
                            data-modal-title                = "{{ cleanLang(__('lang.edit_user')) }}"
                            data-action-url                 = "{{ urlResource('/users/' . $contact->id . '?ref=list') }}"
                            data-action-method              = "PUT"
                            data-action-ajax-class          = ""
                            data-action-ajax-loading-target = "contacts-td-container"
                        >
                            <i class = "sl-icon-note"></i>
                        </button>
                    @endif

                    <!--send email-->
                    @if (auth()->user()->is_team)
                        <button
                            type                            = "button"
                            title                           = "@lang('lang.send_email')"
                            class                           = "data-toggle-action-tooltip btn btn-outline-warning btn-circle btn-sm edit-add-modal-button js-ajax-ux-request reset-target-modal-form"
                            data-toggle                     = "modal"
                            data-target                     = "#commonModal"
                            data-url                        = "{{ url('/appwebmail/compose?view=modal&resource_type=user&resource_id=' . $contact->id) }}"
                            data-loading-target             = "commonModalBody"
                            data-modal-title                = "@lang('lang.send_email')"
                            data-action-url                 = "{{ url('/appwebmail/send') }}"
                            data-action-method              = "POST"
                            data-modal-size                 = "modal-xl"
                            data-action-ajax-loading-target = "clients-td-container"
                        >
                            <i class = "ti-email display-inline-block m-t-3"></i>
                        </button>
                    @endif

                    <!--change password-->
                    @if (config('visibility.action_buttons_change_password'))
                        <button
                            type                            = "button"
                            title                           = "{{ cleanLang(__('lang.update_password')) }}"
                            class                           = "data-toggle-action-tooltip btn btn-outline-default btn-circle btn-sm edit-add-modal-button js-ajax-ux-request reset-target-modal-form"
                            data-toggle                     = "modal"
                            data-target                     = "#commonModal"
                            data-url                        = "{{ urlResource('/user/updatepassword?contact_id=' . $contact->id) }}"
                            data-loading-target             = "commonModalBody"
                            data-modal-title                = "{{ cleanLang(__('lang.update_password')) }}"
                            data-action-url                 = "{{ urlResource('/user/updatepassword') }}"
                            data-action-method              = "PUT"
                            data-action-ajax-class          = ""
                            data-action-ajax-loading-target = "contacts-td-container"
                        >
                            <i class = "sl-icon-lock"></i>
                        </button>
                    @endif

                    <!--more button (team)-->
                    @if (auth()->user()->is_admin)
                        <span class = "list-table-action dropdown font-size-inherit">
                            <button
                                type          = "button"
                                id            = "listTableAction"
                                data-toggle   = "dropdown"
                                aria-haspopup = "true"
                                aria-expanded = "false"
                                title         = "{{ cleanLang(__('lang.more')) }}"
                                class         = "data-toggle-action-tooltip btn btn-outline-default-light btn-circle btn-sm"
                            >
                                <i class = "ti-more"></i>
                            </button>
                            <div
                                class           = "dropdown-menu"
                                aria-labelledby = "listTableAction"
                            >
                                <!--view activity-->
                                <a
                                    class                           = "dropdown-item edit-add-modal-button js-ajax-ux-request reset-target-modal-form"
                                    href                            = "javascript:void(0)"
                                    data-toggle                     = "modal"
                                    data-target                     = "#commonModal"
                                    data-url                        = "{{ url('timeline/user/' . $contact->id) }}"
                                    data-loading-target             = "commonModalBody"
                                    data-modal-title                = "@lang('lang.view_activity') - {{ $contact->first_name }} {{ $contact->last_name }}"
                                    data-modal-size                 = "modal-lg"
                                    data-header-close-icon          = "hidden"
                                    data-header-extra-close-icon    = "visible"
                                    data-footer-visibility          = "hidden"
                                    data-action-ajax-loading-target = "commonModalBody"
                                >
                                    @lang('lang.view_activity')
                                </a>
                            </div>
                        </span>
                    @endif

                </span>
                <!--action button-->
            </td>
        @endif
        
    </tr>
@endforeach
<!--each row-->
