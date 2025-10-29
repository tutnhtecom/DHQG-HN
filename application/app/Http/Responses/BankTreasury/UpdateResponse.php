<?php

/** --------------------------------------------------------------------------------
 * This classes renders the response for the [update] process for the team
 * controller
 * @package    Grow CRM
 * @author     NextLoop
 *----------------------------------------------------------------------------------*/

namespace App\Http\Responses\BankTreasury;

use App\Http\Responses\BaseResponse;

class UpdateResponse extends BaseResponse {

    public function toResponse($request) {        
        //set all data to arrays
        foreach ($this->payload as $key => $value) {
            $$key = $value;
        }
        
        $html = view('pages/funding_sources/components/table/ajax', compact('data'))->render();        
        $jsondata['dom_html'][] = array(
            'selector' => "#team_" . $request->input('id'),            
            'action' => 'replace-with',
            'value' => $html);

        //for own profile, replace user name in top nav
        if ($request->input('id') == auth()->id()) {
            $jsondata['dom_html'][] = array(
                'selector' => "#topnav_username",
                'action' => 'replace',
                'value' => safestr($request->input('unit_name')));
        }
        
        //close modal
        $jsondata['dom_visibility'][] = array('selector' => '#commonModal', 'action' => 'close-modal');

        //notice
        $jsondata['notification'] = array('type' => 'success', '`value`' => __('lang.request_has_been_completed'));

        //response
        return response()->json($jsondata);

    }
    public function toResponse1($request) {        
        foreach ($this->payload as $key => $value) {
            $$key = $value;
        }
        $html = view('pages/funding_sources/components/table/ajax', compact('data'))->render(); 
        $params = [
            'commonModalBody'   => '#commonModalBody',
            'replace'           => 'replace',
            'html'              => $html,
            'commonModalFooter' => '#commonModalFooter',
            'show'              => 'close-modal',
            'NXTeamCreate'      => 'NXTeamCreate'
        ];
        $jsondata = $this->response($params);        
        return response()->json($jsondata);
    }
}
