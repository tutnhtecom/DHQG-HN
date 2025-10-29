<?php

/** --------------------------------------------------------------------------------
 * This classes renders the response for the [store] process for the team
 * controller
 * @package    Grow CRM
 * @author     NextLoop
 *----------------------------------------------------------------------------------*/

namespace App\Http\Responses\StateTreasury;

use Illuminate\Contracts\Support\Responsable;

class StoreResponse implements Responsable
{

    private $payload;

    public function __construct($payload = array())
    {
        $this->payload = $payload;
    }

    public function toResponse($request){
        try {
            //set all data to arrays
            foreach ($this->payload as $key => $value) {
                $$key = $value;
            }            
            //prepend use on top of list
            $html = view('pages/bank_treasury/components/table/ajax', compact('data'))->render();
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
