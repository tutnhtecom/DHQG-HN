<?php

namespace App\Http\Responses\Roles;

use App\Http\Responses\BaseResponse;

class CreateResponse extends BaseResponse {
    public function toResponse($request) {

        //set all data to arrays
        foreach ($this->payload as $key => $value) {
            $$key = $value;
        }

        //set the view
        config(['response.mode' => 'create']);

        //render the form
        $html = view('ro::add-edit-inc', compact('page'))->render();
        $jsondata['dom_html'][] = array(
            'selector' => '#commonModalBody',
            'action' => 'replace',
            'value' => $html);

        //show modal footer
        $jsondata['dom_visibility'][] = array('selector' => '#commonModalFooter', 'action' => 'show');

        // POSTRUN FUNCTIONS------
        $jsondata['postrun_functions'][] = [
            'value' => 'NXSettingsRoles',
        ];

        //ajax response
        return response()->json($jsondata);

    }

}
