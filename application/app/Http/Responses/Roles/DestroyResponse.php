<?php

namespace App\Http\Responses\Roles;

use App\Http\Responses\BaseResponse;
use Illuminate\Contracts\Support\Responsable;

class DestroyResponse extends BaseResponse {
    public function toResponse($request) {
        //set all data to arrays
        foreach ($this->payload as $key => $value) {
            $$key = $value;
        }
                
        //hide and remove all deleted rows
        $jsondata['dom_visibility'][] = array(
            'selector' => '#role_' . $id,
            'action' => 'slideup-slow-remove',
        );
        
        //close modal
        $jsondata['dom_visibility'][] = array('selector' => '#commonModal', 'action' => 'close-modal');

        //notice
        $jsondata['notification'] = array('type' => 'success', 'value' => __('lang.request_has_been_completed'));
        
        //response
        return response()->json($jsondata);

    }

}
