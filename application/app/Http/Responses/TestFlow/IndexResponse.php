<?php

namespace App\Http\Responses\TestFlow;

use App\Http\Responses\BaseResponse;

class IndexResponse extends BaseResponse
{
    public function toResponse($request)
    {
        return view('pages.test_flow.index', [
            'payload' => $this->payload,
            'page' => $this->payload['page'],
            'data' => collect([]),
        ]);
    }
}
