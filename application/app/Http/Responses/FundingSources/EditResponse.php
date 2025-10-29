<?php

/** --------------------------------------------------------------------------------
 * This classes renders the response for the [edit] process for the team
 * controller
 * @package    Grow CRM
 * @author     NextLoop
 *----------------------------------------------------------------------------------*/

namespace App\Http\Responses\FundingSources;

use App\Http\Responses\BaseResponse;

class EditResponse extends BaseResponse {   
    public function toResponse($request) {                
        foreach ($this->payload as $key => $value) {
            $$key = $value;
        }        
        $html = view('pages/funding_sources/edit-create-inc', compact('page', 'data', 'roles'))->render();  
        $params = [
            'commonModalBody'   => '#commonModalBody',
            'replace'           => 'replace',
            'html'              => $html,
            'commonModalFooter' => '#commonModalFooter',
            'show'              => 'show',
            'NXTeamCreate'      => 'NXTeamCreate'
        ];
        $jsondata = $this->response($params);        
        
        return response()->json($jsondata);
    }
}
