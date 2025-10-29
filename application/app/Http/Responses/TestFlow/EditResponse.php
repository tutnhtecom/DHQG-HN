<?php

namespace App\Http\Responses\TestFlow;

use App\Http\Responses\BaseResponse;

class EditResponse extends BaseResponse
{
    public function toResponse($request)
    {
        $payload = $this->payload;
        return view('pages.test_flow.modal.edit', compact('payload'));
    }
}
