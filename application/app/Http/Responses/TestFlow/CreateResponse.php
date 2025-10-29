<?php

namespace App\Http\Responses\TestFlow;

use App\Http\Responses\BaseResponse;

class CreateResponse extends BaseResponse
{
    public function toResponse($request)
    {
        $html = view('pages.test_flow.add_edit_modal', [
            'data' => collect([]),
        ])->render();
        
        $jsondata['dom_html'][] = array(
            'selector' => '#commonModalBody',
            'action'   => 'replace',
            'value'    => $html
        );

        $jsondata['dom_visibility'][] = [
            'selector' => '#commonModalFooter',
            'action'   => 'show',
        ];

        return response()->json($jsondata);
    }
}
