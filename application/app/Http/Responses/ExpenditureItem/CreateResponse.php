<?php

namespace App\Http\Responses\ExpenditureItem;

use App\Http\Responses\BaseResponse;

class CreateResponse extends BaseResponse
{
    public function toResponse($request)
    {
        foreach ($this->payload as $key => $value) {
            $$key = $value;
        }

        $html = view('pages.expenditure_item.create-inc', compact('projects', 'investors', 'contractors'))->render();
        $params = [
            'commonModalBody'   => '#commonModalBody',
            'replace'           => 'replace',
            'html'              => $html,
            'commonModalFooter' => '#commonModalFooter',
            'show'              => 'show',
            'NXTeamCreate'      => 'NXExpenditureItemCreate'
        ];

        $jsondata = $this->response($params);
        return response()->json($jsondata);
    }
}
