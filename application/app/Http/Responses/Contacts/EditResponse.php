<?php

namespace App\Http\Responses\Contacts;

use App\Http\Responses\BaseResponse;

class EditResponse extends BaseResponse {

    public function toResponse($request) {

        //set all data to arrays
        foreach ($this->payload as $key => $value) {
            $$key = $value;
        }       

        //render the form
        $html = view('pages/contacts/components/modals/add-edit-inc', compact('page', 'user', 'role'))->render();
        $jsondata['dom_html'][] = array(
            'selector' => '#commonModalBody',
            'action' => 'replace',
            'value' => $html);

        //show modal footer
        $jsondata['dom_visibility'][] = array('selector' => '#commonModalFooter', 'action' => 'show');

        // POSTRUN FUNCTIONS------
        $jsondata['postrun_functions'][] = [
            'value' => 'NXContacts',
        ];

        //ajax response
        return response()->json($jsondata);
    }

}
