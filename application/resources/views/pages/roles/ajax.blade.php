 @foreach ($roles as $key => $item)
     <tr id="role_{{ $item->id ?? '1' }}">
         <!-- Project Size -->
         <td class="role_col_project_size">
             {{ $item->role_name ?? '' }}
         </td>

         <!-- Funding Source ID -->
         <td class="role_col_roles_slug">
             {{ $item->role_slug ?? '' }}
         </td>

         <!-- Funding Source ID -->
         <td class="role_col_roles_status">
             {{ isset($item->role_status) ? renderText($item->role_status, 'role_status') : '' }}
         </td>

         <td class="role_col_start_date">
             {{ isset($item->created_at) ? convertDatetime($item->created_at, 'd/m/Y H:i') : '' }}
         </td>

         <td class="roles_col_action actions_column">
             <!--action button-->
             <span class="list-table-action dropdown font-size-inherit">
                 @if (isset($item->id) && $item->id != App\Models\SysRoles::IS_ROOT)
                     <button
                         type="button"
                         title="{{ cleanLang(__('lang.edit')) }}"
                         class="data-toggle-action-tooltip btn btn-outline-success btn-circle btn-sm edit-add-modal-button js-ajax-ux-request reset-target-modal-form"
                         data-toggle="modal"
                         data-target="#commonModal"
                         data-url="{{ url('/roles/' . $item->id . '/edit') }}"
                         data-loading-target="commonModalBody"
                         data-modal-title="{{ cleanLang(__('lang.edit_user_role')) }}"
                         data-modal-size="modal-xl"
                         data-action-url="{{ url('/roles/' . $item->id) }}"
                         data-action-method="PUT"
                         data-action-ajax-class=""
                         data-action-ajax-loading-target="roles-td-container"
                     >
                         <i class="sl-icon-note"></i>
                     </button>

                     <button
                         type="button"
                         title="{{ cleanLang(__('lang.delete')) }}"
                         class="data-toggle-action-tooltip btn btn-outline-danger btn-circle btn-sm confirm-action-danger"
                         data-confirm-title="{{ cleanLang(__('lang.delete_user_role')) }}"
                         data-confirm-text="{{ cleanLang(__('lang.are_you_sure')) }}"
                         data-ajax-type="DELETE"
                         data-url="{{ url('/') }}/roles/{{ $item->id }}"
                     >
                         <i class="sl-icon-trash"></i>
                     </button>
                 @endif


             </span>
             <!--action button-->
         </td>
     </tr>
 @endforeach
