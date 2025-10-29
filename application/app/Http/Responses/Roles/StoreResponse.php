<?php
namespace App\Http\Responses\Roles;

use App\Http\Responses\BaseResponse;
use Illuminate\Contracts\Support\Responsable;

class StoreResponse implements Responsable {

    private $payload;

    public function __construct($payload = array()) {
        $this->payload = $payload;
    }

    public function toResponse($request) {

        //set all data to arrays
        foreach ($this->payload as $key => $value) {
            $$key = $value;
        }
        
        $html = view('pages/roles/ajax', compact('roles'))->render();
        $jsondata['dom_html'][] = array(
            'selector' => '#ro-td-container',
            'action' => 'replace',
            'value' => $html);

        //close modal
        $jsondata['dom_visibility'][] = array('selector' => '#commonModal', 'action' => 'close-modal');

        //notice
        $jsondata['notification'] = array('type' => 'success', 'value' => __('lang.request_has_been_completed'));
        
        //response
        return response()->json($jsondata);

    }

}
