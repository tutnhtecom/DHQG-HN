<?php

namespace App\Http\Responses\FundingSources;

use App\Http\Responses\BaseResponse;


class CreateResponse extends BaseResponse {
    public function toResponse($request) {        
        $page = $this->payload['page'];
        $roles = $this->payload['roles'];
        $html = view('pages/funding_sources/edit-create-inc', compact('page', 'roles'))->render();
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

