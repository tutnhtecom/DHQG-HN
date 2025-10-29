<?php

namespace App\Http\Responses\Roles;

use App\Http\Responses\BaseResponse;


class UpdateResponse extends BaseResponse {   
    public function toResponse($request) {

        //set all data to arrays
        foreach ($this->payload as $key => $value) {
            $$key = $value;
        }
        
        //replace the row of this record
        $html = view('ro::ajax', compact('roles'))->render();
        $jsondata['dom_html'][] = array(
            'selector' => "#role_" . $roles->id,
            'action' => 'replace-with',
            'value' => $html);        
        //close modal
        $jsondata['dom_visibility'][] = array('selector' => '#commonModal', 'action' => 'close-modal');

        //notice
        $jsondata['notification'] = array('type' => 'success', 'value' => __('lang.request_has_been_completed'));
        
        //response
        return response()->json($jsondata);

    }

}
