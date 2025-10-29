<?php

namespace App\Http\Responses\Roles;

use App\Http\Responses\BaseResponse;
use Illuminate\Contracts\Support\Responsable;

class EditResponse extends BaseResponse {
   
    public function toResponse($request) {

        //set all data to arrays
        foreach ($this->payload as $key => $value) {
            $$key = $value;
        }
        //set the view
        config(['response.mode' => 'edit']);

        //render the form
        $html = view('ro::add-edit-inc', compact('roles'))->render();
        $jsondata['dom_html'][] = array(
            'selector' => '#commonModalBody',
            'action' => 'replace',
            'value' => $html);

        //show modal barter
        $jsondata['dom_visibility'][] = array('selector' => '#commonModalFooter', 'action' => 'show');

        // POSTRUN FUNCTIONS------
        $jsondata['postrun_functions'][] = [
            'value' => 'NXSettingsRoles',
        ];

        //ajax response
        return response()->json($jsondata);
    }

}
