<?php

/** --------------------------------------------------------------------------------
 * This classes renders the response for the [store] process for the team
 * controller
 * @package    Grow CRM
 * @author     NextLoop
 *----------------------------------------------------------------------------------*/

namespace App\Http\Responses\ProjectManagement;

use App\Http\Responses\BaseResponse;
use Illuminate\Contracts\Support\Responsable;

class DetailsResponse extends BaseResponse{
    
        public function toResponse($request) {

        //set all data to arrays
        foreach ($this->payload as $key => $value) {
            $$key = $value;
        }

        //render the form        
        $html = view('pages/project_management/details-modal-inc', compact('page', 'data', 'roles'))->render();        
        $jsondata['dom_html'][] = array(
            'selector' => '#commonModalBody',
            'action' => 'replace',
            'value' => $html);

        //show modal footer
        $jsondata['dom_visibility'][] = array('selector' => '#commonModalFooter', 'action' => 'show');

        // POSTRUN FUNCTIONS------
        $jsondata['postrun_functions'][] = [
            'value' => 'NXTeamCreate',
        ];

        //ajax response
        return response()->json($jsondata);
    }
}
