<?php

namespace App\Http\Responses\FundingSources;

use App\Http\Responses\BaseResponse;

class StoreResponse extends BaseResponse
{
    public function toResponse($request){
        try {           
            //set all data to arrays
            foreach ($this->payload as $key => $value) {
                $$key = $value;
            }            
            
            $html = view('pages/funding_sources/ajax', compact('data'))->render();
            $jsondata['dom_html'][] = array(
                'selector' => '#team-td-container',
                'action' => 'prepend',
                'value' => $html
            );
            //close modal
            $jsondata['dom_visibility'][] = array('selector' => '#commonModal', 'action' => 'close-modal');

            //notice
            $jsondata['notification'] = array('type' => 'success', 'value' => __('lang.request_has_been_completed'));

            //response
            return response()->json($jsondata);
        } catch (\Throwable | \Exception $th) {
            return [
                "status"    => false,
                "message"   => $th->getMessage()
            ];
        }
    }
}
