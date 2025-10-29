<?php

namespace App\Http\Responses\Contacts;

use App\Http\Responses\BaseResponse;

class UpdateResponse extends BaseResponse {

    public function toResponse($request) {
        //set all data to arrays
        foreach ($this->payload as $key => $value) {
            $$key = $value;
        }
        
        if (request('ref') == 'profile-modal') {
            //render the form
            $html = view('pages/contacts/components/modals/show', compact('page', 'contact'))->render();
            $jsondata['dom_html'][] = array(
                'selector' => '#commonModalBody',
                'action' => 'replace',
                'value' => $html);

            $jsondata['dom_html'][] = array(
                'selector' => '#commonModalTitle',
                'action' => 'replace',
                'value' => '');

            //show modal footer
            $jsondata['dom_visibility'][] = array('selector' => '#commonModalFooter', 'action' => 'hide');
        } else {
            //close modal
            $jsondata['dom_visibility'][] = array('selector' => '#commonModal', 'action' => 'close-modal');

        }

        //replace the row of this record
        $full_name = $contacts->first()->first_name . ' ' . $contacts->first()->last_name;
        $jsondata['dom_html'][] = array(
            'selector' => ".user_profile_name_" . $contacts->first()->id,
            'action' => 'replace',
            'value' => $full_name);

        //for own profile, replace user name in top nav
        if ($user->id == auth()->id()) {
            $jsondata['dom_html'][] = array(
                'selector' => "#topnav_username",
                'action' => 'replace',
                'value' => safestr($user->first_name));
            $jsondata['dom_html'][] = array(
                'selector' => "#topnav_dropdown_full_name",
                'action' => 'replace',
                'value' => safestr($user->full_name));
            $jsondata['dom_html'][] = array(
                'selector' => "#topnav_dropdown_email",
                'action' => 'replace',
                'value' => safestr($user->email));
        }

        //reset original owner row
        if (request('account_owner') == 'yes') {            
            $contacts = $original_owner;
            $html = view('pages/contacts/components/table/ajax', compact('contacts'))->render();
            $jsondata['dom_html'][] = array(
                'selector' => "#contact_" . $contacts->first()->id,
                'action' => 'replace-with',
                'value' => $html);
        }
        
        //notice
        $jsondata['notification'] = array('type' => 'success', 'value' => __('lang.request_has_been_completed'));

        //response
        return response()->json($jsondata);

    }


}
