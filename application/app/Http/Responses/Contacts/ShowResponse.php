<?php

/** --------------------------------------------------------------------------------
 * This classes renders the response for the [edit] process for the contacts
 * controller
 * @package    Grow CRM
 * @author     NextLoop
 *----------------------------------------------------------------------------------*/

namespace App\Http\Responses\Contacts;

use App\Http\Responses\BaseResponse;

class ShowResponse extends BaseResponse {
    
    public function toResponse($request) {

        //set all data to arrays
        foreach ($this->payload as $key => $value) {
            $$key = $value;
        }

        //render the form
        $html = view('pages/contacts/components/modals/show', compact('page', 'contact'))->render();
        $jsondata['dom_html'][] = array(
            'selector'  => '#commonModalBody',
            'action'    => 'replace',
            'value'     => $html);       
        return response()->json($jsondata);
    }

}
